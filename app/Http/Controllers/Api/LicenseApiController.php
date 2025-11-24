<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activation;
use App\Models\License;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LicenseApiController extends Controller
{
    /**
     * Verify a license key
     * POST /api/license/verify
     */
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string',
            'product_slug' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid request parameters',
                'errors' => $validator->errors(),
            ], 422);
        }

        $license = License::with(['product', 'customer'])
            ->where('license_key', $request->license_key)
            ->whereHas('product', function ($q) use ($request) {
                $q->where('slug', $request->product_slug);
            })
            ->first();

        if (!$license) {
            return response()->json([
                'success' => false,
                'error' => 'License not found',
            ], 404);
        }

        if (!$license->isValid()) {
            $reason = 'License is not valid';
            if ($license->status !== 'active') {
                $reason = "License status: {$license->status}";
            } elseif ($license->expires_at && $license->expires_at->isPast()) {
                $reason = 'License has expired';
            } elseif ($license->customer && $license->customer->is_blocked) {
                $reason = 'Customer account is blocked';
            }

            return response()->json([
                'success' => false,
                'error' => $reason,
                'license' => [
                    'status' => $license->status,
                    'expires_at' => $license->expires_at?->toIso8601String(),
                ],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'license' => [
                'type' => $license->type,
                'status' => $license->status,
                'max_activations' => $license->max_activations,
                'activations_used' => $license->activations_count,
                'activations_remaining' => $license->remainingActivations(),
                'expires_at' => $license->expires_at?->toIso8601String(),
                'product' => [
                    'name' => $license->product->name,
                    'version' => $license->product->version,
                ],
            ],
        ]);
    }

    /**
     * Activate a license
     * POST /api/license/activate
     */
    public function activate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string',
            'product_slug' => 'required|string',
            'domain' => 'nullable|string|max:255',
            'machine_id' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid request parameters',
                'errors' => $validator->errors(),
            ], 422);
        }

        $license = License::with('product')
            ->where('license_key', $request->license_key)
            ->whereHas('product', function ($q) use ($request) {
                $q->where('slug', $request->product_slug);
            })
            ->first();

        if (!$license) {
            return response()->json([
                'success' => false,
                'error' => 'License not found',
            ], 404);
        }

        if (!$license->canActivate()) {
            if (!$license->isValid()) {
                return response()->json([
                    'success' => false,
                    'error' => 'License is not valid',
                ], 403);
            }

            return response()->json([
                'success' => false,
                'error' => 'Maximum activations reached',
                'max_activations' => $license->max_activations,
                'activations_used' => $license->activations_count,
            ], 403);
        }

        // Check if already activated for this domain/machine
        $existingActivation = $license->activations()
            ->where('is_active', true)
            ->where(function ($q) use ($request) {
                if ($request->domain) {
                    $q->where('domain', $request->domain);
                }
                if ($request->machine_id) {
                    $q->orWhere('machine_id', $request->machine_id);
                }
            })
            ->first();

        if ($existingActivation) {
            return response()->json([
                'success' => true,
                'message' => 'License already activated for this domain/machine',
                'activation' => [
                    'id' => $existingActivation->id,
                    'domain' => $existingActivation->domain,
                    'activated_at' => $existingActivation->activated_at->toIso8601String(),
                ],
            ]);
        }

        // Create new activation
        $activation = Activation::create([
            'license_id' => $license->id,
            'domain' => $request->domain,
            'ip_address' => $request->ip(),
            'machine_id' => $request->machine_id,
            'user_agent' => $request->userAgent(),
            'is_active' => true,
            'activated_at' => now(),
        ]);

        $license->increment('activations_count');

        return response()->json([
            'success' => true,
            'message' => 'License activated successfully',
            'activation' => [
                'id' => $activation->id,
                'domain' => $activation->domain,
                'activated_at' => $activation->activated_at->toIso8601String(),
            ],
            'license' => [
                'activations_used' => $license->fresh()->activations_count,
                'activations_remaining' => $license->fresh()->remainingActivations(),
            ],
        ]);
    }

    /**
     * Deactivate a license
     * POST /api/license/deactivate
     */
    public function deactivate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string',
            'domain' => 'nullable|string',
            'machine_id' => 'nullable|string',
            'activation_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid request parameters',
            ], 422);
        }

        $license = License::where('license_key', $request->license_key)->first();

        if (!$license) {
            return response()->json([
                'success' => false,
                'error' => 'License not found',
            ], 404);
        }

        $activationQuery = $license->activations()->where('is_active', true);

        if ($request->activation_id) {
            $activationQuery->where('id', $request->activation_id);
        } elseif ($request->domain) {
            $activationQuery->where('domain', $request->domain);
        } elseif ($request->machine_id) {
            $activationQuery->where('machine_id', $request->machine_id);
        } else {
            return response()->json([
                'success' => false,
                'error' => 'Please provide domain, machine_id, or activation_id',
            ], 422);
        }

        $activation = $activationQuery->first();

        if (!$activation) {
            return response()->json([
                'success' => false,
                'error' => 'Active activation not found',
            ], 404);
        }

        $activation->deactivate();

        return response()->json([
            'success' => true,
            'message' => 'License deactivated successfully',
            'license' => [
                'activations_used' => $license->fresh()->activations_count,
                'activations_remaining' => $license->fresh()->remainingActivations(),
            ],
        ]);
    }

    /**
     * Check license status (lightweight)
     * GET /api/license/check
     */
    public function check(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'license_key' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
            ]);
        }

        $license = License::where('license_key', $request->license_key)->first();

        if (!$license || !$license->isValid()) {
            return response()->json([
                'valid' => false,
            ]);
        }

        return response()->json([
            'valid' => true,
            'type' => $license->type,
        ]);
    }
}
