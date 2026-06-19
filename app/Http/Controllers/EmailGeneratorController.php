<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\AiMailWriterInterface;
use App\Exceptions\AiException;
use App\Http\Requests\GenerateEmailRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

final class EmailGeneratorController extends Controller
{
    /**
     * Show the e-mail assistant form.
     */
    public function index(): View
    {
        return view('generator.index');
    }

    /**
     * Generate an e-mail from the submitted brief using the configured AI provider.
     */
    public function generate(GenerateEmailRequest $request, AiMailWriterInterface $writer): View|RedirectResponse
    {
        $dto = $request->toDto();

        try {
            $email = $writer->generate($dto);
        } catch (AiException $exception) {
            Log::warning('AI e-mail generation failed.', ['exception' => $exception->getMessage()]);

            return back()
                ->withInput()
                ->with('error', $exception->userMessage());
        }

        $request->user()->emailGenerations()->create([
            'recipient' => $dto->recipient,
            'brief' => $dto->brief,
            'tone' => $dto->tone,
            'length' => $dto->length,
            'generated_subject' => $email->subject,
            'generated_body' => $email->body,
            'model' => $email->model,
        ]);

        return view('generator.index', [
            'result' => $email,
            'submitted' => $request->validated(),
        ]);
    }
}
