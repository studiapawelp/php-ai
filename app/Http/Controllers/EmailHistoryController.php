<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\EmailGeneration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class EmailHistoryController extends Controller
{
    /**
     * Show a paginated list of the current user's generated e-mails.
     */
    public function index(Request $request): View
    {
        $generations = $request->user()
            ->emailGenerations()
            ->latest()
            ->paginate(10);

        return view('history.index', ['generations' => $generations]);
    }

    /**
     * Show the details of a single generated e-mail.
     */
    public function show(Request $request, EmailGeneration $emailGeneration): View
    {
        abort_unless($emailGeneration->user_id === $request->user()->id, 403);

        return view('history.show', ['generation' => $emailGeneration]);
    }
}
