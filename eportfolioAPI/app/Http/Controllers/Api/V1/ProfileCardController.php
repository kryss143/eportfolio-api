<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileCardResource;
use App\Models\ProfileCard;
use App\Support\DegradedMode;
use App\Support\MongoProbe;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use MongoDB\Driver\Exception\AuthenticationException;
use MongoDB\Driver\Exception\ConnectionException;
use MongoDB\Driver\Exception\RuntimeException as MongoRuntimeException;

class ProfileCardController extends Controller
{
    use FallbackData;

    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $cards = $this->withFallback(
            fn () => ProfileCard::paginate($validated['per_page'] ?? 15),
            'profile_cards'
        );

        return ProfileCardResource::collection($cards);
    }

    public function show(Request $request): ProfileCardResource
    {
        try {
            $card = ProfileCard::singleton();
        } catch (ConnectionException|AuthenticationException|MongoRuntimeException $e) {
            MongoProbe::flush();
            DegradedMode::mark();

            $card = new ProfileCard([
                'status' => ProfileCard::STATUS_WORKING,
                'company' => null,
                'techStack' => [],
                'experienceYears' => null,
            ]);
        }

        return new ProfileCardResource($card);
    }
}
