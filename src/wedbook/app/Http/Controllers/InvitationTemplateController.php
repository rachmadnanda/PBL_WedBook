<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\InvitationTemplate;
use Illuminate\Http\Request;

class InvitationTemplateController extends Controller
{
    public function index(Event $event)
    {
        $this->authorize('view', $event);
        $templates = $event->invitationTemplates()->get();
        return view('invitation-templates.templates-gallery', compact('event', 'templates'));
    }

    public function create(Event $event)
    {
        $this->authorize('update', $event);
        $template = new InvitationTemplate();
        $edit = false;
        return view('invitation-templates.form', compact('event', 'template', 'edit'));
    }

    public function store(Request $request, Event $event)
    {
        $this->authorize('update', $event);
        
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'message' => 'required|string',
            'background_color' => 'required|string',
            'text_color' => 'required|string',
            'accent_color' => 'required|string',
            'include_qr_code' => 'boolean',
            'include_map_link' => 'boolean',
        ]);

        $validated['event_id'] = $event->id;
        $validated['include_qr_code'] = $request->has('include_qr_code');
        $validated['include_map_link'] = $request->has('include_map_link');

        InvitationTemplate::create($validated);

        return redirect()->route('events.show', $event)->with('success', 'Invitation template created successfully!');
    }

    public function edit(Event $event, InvitationTemplate $template)
    {
        $this->authorize('update', $event);
        $edit = true;
        return view('invitation-templates.form', compact('event', 'template', 'edit'));
    }

    public function update(Request $request, Event $event, InvitationTemplate $template)
    {
        $this->authorize('update', $event);
        
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'message' => 'required|string',
            'background_color' => 'required|string',
            'text_color' => 'required|string',
            'accent_color' => 'required|string',
            'include_qr_code' => 'boolean',
            'include_map_link' => 'boolean',
        ]);

        $validated['include_qr_code'] = $request->has('include_qr_code');
        $validated['include_map_link'] = $request->has('include_map_link');

        $template->update($validated);

        return redirect()->route('events.show', $event)->with('success', 'Invitation template updated successfully!');
    }

    public function destroy(Event $event, InvitationTemplate $template)
    {
        $this->authorize('delete', $event);
        $template->delete();

        return redirect()->route('events.show', $event)->with('success', 'Invitation template deleted successfully!');
    }
}
