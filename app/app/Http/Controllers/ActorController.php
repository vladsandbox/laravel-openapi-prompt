<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActorRequest;
use App\Services\ActorService;
use App\Services\OpenAIService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse as JsonResponseAlias;
use Illuminate\Http\RedirectResponse;

class ActorController extends Controller
{
    public function __construct(private OpenAIService $openAIService,
                                private ActorService  $actorService)
    {
    }

    public function index()
    {
        return view('actor-form');
    }

    public function store(ActorRequest $request): RedirectResponse
    {
        try {
            $this->actorService->createActor(
                $request->input('email'),
                $request->input('description'),
                $request->getDescriptionHash()
            );

            return redirect()->route('submissions');
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors([
                'description' => $e->getMessage()
            ])->withInput();
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'An error occurred while processing your request: ' . $e->getMessage()
            ])->withInput();
        }
    }

    public function submissions(): Factory|View
    {
        $submissions = $this->actorService->getAllActors();
        return view('submissions', compact('submissions'));
    }

    public function getPromptValidation(): JsonResponseAlias
    {
        return response()->json([
            'message' => $this->openAIService->getActorExtractionPrompt()
        ]);
    }
}
