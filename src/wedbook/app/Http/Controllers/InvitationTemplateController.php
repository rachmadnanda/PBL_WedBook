<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\InvitationTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationTemplateController extends Controller
{
    public function home()
    {
        $events = Event::where('user_id', Auth::id())->get();
        return view('invitation-templates.index', compact('events'));
    }

    public function index(Event $event)
    {
        $templates = $event->invitationTemplates()->get();
        return view('invitation-templates.templates-gallery', compact('event', 'templates'));
    }

    public function create(Event $event)
    {
        $template = new InvitationTemplate();
        $edit = false;
        return view('invitation-templates.form', compact('event', 'template', 'edit'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'template_image' => 'nullable|image|max:5120',
            'message' => 'required|string|max:1000',
            'background_color' => 'required|string',
            'text_color' => 'required|string',
            'accent_color' => 'required|string',
        ]);

        // Set event_id
        $validated['event_id'] = $event->id;
        
        // Handle booleans
        $validated['include_qr_code'] = $request->has('include_qr_code') ? 1 : 0;
        $validated['include_map_link'] = $request->has('include_map_link') ? 1 : 0;

        // Handle image upload
        if ($request->hasFile('template_image')) {
            $validated['template_image'] = $request->file('template_image')->store('templates', 'public');
        }

        // Create template
        InvitationTemplate::create($validated);

        return redirect()->route('events.show', $event->id)->with('success', 'Template berhasil dibuat!');
    }

    public function edit(Event $event, InvitationTemplate $template)
    {
        $edit = true;
        return view('invitation-templates.form', compact('event', 'template', 'edit'));
    }

    public function update(Request $request, Event $event, InvitationTemplate $template)
    {
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'template_image' => 'nullable|image|max:5120',
            'message' => 'required|string',
            'background_color' => 'required|string',
            'text_color' => 'required|string',
            'accent_color' => 'required|string',
            'include_qr_code' => 'boolean',
            'include_map_link' => 'boolean',
        ]);

        $validated['include_qr_code'] = $request->has('include_qr_code');
        $validated['include_map_link'] = $request->has('include_map_link');

        // Handle image upload
        if ($request->hasFile('template_image')) {
            // Delete old image if exists
            if ($template->template_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($template->template_image);
            }
            $validated['template_image'] = $request->file('template_image')->store('templates', 'public');
        }

        $template->update($validated);

        return redirect()->route('events.show', $event->id)->with('success', 'Invitation template updated successfully!');
    }

    public function destroy(Event $event, InvitationTemplate $template)
    {
        $template->delete();

        return redirect()->route('events.show', $event->id)->with('success', 'Invitation template deleted successfully!');
    }

    public function preview(Event $event, InvitationTemplate $template)
    {
        // Get first guest for preview (but we'll show all guests in the preview)
        $guest = $event->guests()->first();
        
        if (!$guest) {
            return redirect()->route('invitation-templates.index', $event)
                ->with('error', 'No guests found for preview');
        }
        
        return view('invitation-templates.preview-with-guests', compact('event', 'template', 'guest'));
    }

    public function showInvitation($eventSlug, $guestId)
    {
        $event = Event::where('slug', $eventSlug)->firstOrFail();
        $guest = Guest::findOrFail($guestId);
        
        if ($guest->event_id !== $event->id) {
            abort(403);
        }
        
        $template = $event->activeTemplate() ?? $event->invitationTemplates()->first();
        
        if (!$template) {
            abort(404, 'No invitation template found');
        }
        
        return view('invitation-templates.show', compact('event', 'template', 'guest'));
    }
}
