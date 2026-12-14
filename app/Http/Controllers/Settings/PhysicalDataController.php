<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\EstimateHeartRateRequest;
use App\Http\Requests\Settings\PhysicalDataUpdateRequest;
use App\Http\Resources\PhysicalDataResource;
use App\Http\Resources\UserResource;
use App\Models\PhysicalData;
use App\Support\Services\HeartRateEstimationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PhysicalDataController extends Controller
{
    /**
     * Show the user's training settings page.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user();
        $physicalData = $user->physicalData()->latest()->first() 
            ?? new PhysicalData(['user_id' => $user->id]);

        return Inertia::render('settings/PhysicalData', [
            'physicalData' => new PhysicalDataResource($physicalData),
            'user' => new UserResource($user)
        ]);
    }

    /**
     * Update the user's training settings.
     */
    public function update(PhysicalDataUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        // Set the users date of birth and sex.
        if ($data['sex'] || $data['date_of_birth']) {
            $user->update([
                'sex' => $data['sex'],
                'date_of_birth' => $data['date_of_birth'],
            ]);
        }

        new PhysicalData()->record($user, $data);

        return to_route('physical-data.edit');
    }

    public function estimateHeartRate(EstimateHeartRateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $age = Carbon::parse($data['date_of_birth'])->age;
        $estimates = app(HeartRateEstimationService::class)->estimate($age);

        return response()->json($estimates);
    }
}
