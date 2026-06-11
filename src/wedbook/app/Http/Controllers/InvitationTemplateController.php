<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\InvitationTemplate;
use App\Models\RSVP;
use App\Services\SimpleTemplateBuilder;
use App\Services\WhatsAppInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvitationTemplateController extends Controller
{
    private function templateCustomFields(InvitationTemplate $template): array
    {
        if (is_array($template->custom_fields)) {
            return $template->custom_fields;
        }

        return json_decode($template->custom_fields ?? '[]', true) ?: [];
    }

    public function home()
    {
        $events = Event::where('user_id', Auth::id())->get();
        return view('invitation-templates.index', compact('events'));
    }

    public function index(Event $event)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        $templates = $event->invitationTemplates()->get();
        $presets = SimpleTemplateBuilder::getPresets();
        return view('invitation-templates.templates-gallery', compact('event', 'templates', 'presets'));
    }

    public function create(Event $event)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        $template = new InvitationTemplate();
        $edit = false;
        $presets = SimpleTemplateBuilder::getPresets();
        return view('invitation-templates.simple-builder', compact('event', 'template', 'edit', 'presets'));
    }

    public function store(Request $request, Event $event)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'invitation_type' => 'required|in:web,image',
            'template_image' => 'nullable|image|max:5120',
            'design_preset' => 'nullable|string',
            'font' => 'nullable|string',
            'accent_color' => 'nullable|string',
            'text_color' => 'nullable|string',
            'qr_position' => 'nullable|string',
            'qr_position_x' => 'nullable|numeric',
            'qr_position_y' => 'nullable|numeric',
            'guest_name_position_x' => 'nullable|numeric',
            'guest_name_position_y' => 'nullable|numeric',
            'gjs_html' => 'nullable|string',
            'gjs_css' => 'nullable|string',
            'gjs_components' => 'nullable|string',
        ]);

        $customFields = [
            'invitation_type' => $validated['invitation_type'],
            'design_preset' => $validated['design_preset'] ?? null,
            'font' => $validated['font'] ?? 'serif',
            'accent_color' => $validated['accent_color'] ?? '#7a5d47',
            'text_color' => $validated['text_color'] ?? '#1a1a1a',
            'qr_position' => [
                'x' => $validated['qr_position_x'] ?? 50,
                'y' => $validated['qr_position_y'] ?? 84,
            ],
            'custom_css' => $request->gjs_css,
            'gjs_data' => $request->gjs_components,
        ];

        $guestNamePosition = [
            'x' => $validated['guest_name_position_x'] ?? 50,
            'y' => $validated['guest_name_position_y'] ?? 68,
        ];

        $html = $validated['invitation_type'] === 'web'
            ? SimpleTemplateBuilder::generateTemplate($customFields + [
                'include_qr' => $request->boolean('include_qr_code', true),
                'guest_name_position_x' => $guestNamePosition['x'],
                'guest_name_position_y' => $guestNamePosition['y'],
                'qr_position_x' => $customFields['qr_position']['x'],
                'qr_position_y' => $customFields['qr_position']['y'],
            ], $event)
            : '';

        $templateData = [
            'event_id' => $event->id,
            'template_name' => $validated['template_name'],
            'message' => $html,
            'background_color' => '#ffffff',
            'text_color' => '#000000',
            'accent_color' => '#7a5d47',
            'include_qr_code' => $request->boolean('include_qr_code', true),
            'include_map_link' => $request->boolean('include_map_link', true),
            'qr_position' => $validated['qr_position'] ?? 'bottom-center',
            'guest_name_position' => json_encode($guestNamePosition),
            'custom_fields' => $customFields
        ];

        if ($request->hasFile('template_image')) {
            $templateData['template_image'] = $request->file('template_image')->store('templates', 'public');
        }

        InvitationTemplate::create($templateData);

        return redirect()->route('invitation-templates.index', $event->id)->with('success', 'Template berhasil dibuat!');
    }

    public function edit(Event $event, InvitationTemplate $template)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        if ($template->event_id !== $event->id) abort(403);
        $edit = true;
        $presets = SimpleTemplateBuilder::getPresets();
        return view('invitation-templates.simple-builder', compact('event', 'template', 'edit', 'presets'));
    }

    public function update(Request $request, Event $event, InvitationTemplate $template)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        if ($template->event_id !== $event->id) abort(403);
        
        $validated = $request->validate([
            'template_name' => 'required|string|max:255',
            'invitation_type' => 'required|in:web,image',
            'template_image' => 'nullable|image|max:5120',
            'design_preset' => 'nullable|string',
            'font' => 'nullable|string',
            'accent_color' => 'nullable|string',
            'text_color' => 'nullable|string',
            'qr_position' => 'nullable|string',
            'qr_position_x' => 'nullable|numeric',
            'qr_position_y' => 'nullable|numeric',
            'guest_name_position_x' => 'nullable|numeric',
            'guest_name_position_y' => 'nullable|numeric',
            'gjs_html' => 'nullable|string',
            'gjs_css' => 'nullable|string',
            'gjs_components' => 'nullable|string',
        ]);

        $customFields = $this->templateCustomFields($template);
        $customFields['invitation_type'] = $validated['invitation_type'];
        $customFields['design_preset'] = $validated['design_preset'] ?? ($customFields['design_preset'] ?? null);
        $customFields['font'] = $validated['font'] ?? ($customFields['font'] ?? 'serif');
        $customFields['accent_color'] = $validated['accent_color'] ?? ($customFields['accent_color'] ?? '#7a5d47');
        $customFields['text_color'] = $validated['text_color'] ?? ($customFields['text_color'] ?? '#1a1a1a');
        $customFields['qr_position'] = [
            'x' => $validated['qr_position_x'] ?? ($customFields['qr_position']['x'] ?? 50),
            'y' => $validated['qr_position_y'] ?? ($customFields['qr_position']['y'] ?? 84),
        ];
        
        if ($validated['invitation_type'] === 'web') {
            $customFields['custom_css'] = $request->gjs_css;
            $customFields['gjs_data'] = $request->gjs_components;
        }

        $guestNamePosition = [
            'x' => $validated['guest_name_position_x'] ?? 50,
            'y' => $validated['guest_name_position_y'] ?? 68,
        ];

        $templateData = [
            'template_name' => $validated['template_name'],
            'include_qr_code' => $request->boolean('include_qr_code', true),
            'include_map_link' => $request->boolean('include_map_link', true),
            'qr_position' => $validated['qr_position'] ?? 'bottom-center',
            'guest_name_position' => json_encode($guestNamePosition),
            'custom_fields' => $customFields,
        ];
        
        if ($validated['invitation_type'] === 'web') {
            $templateData['message'] = SimpleTemplateBuilder::generateTemplate($customFields + [
                'include_qr' => $request->boolean('include_qr_code', true),
                'guest_name_position_x' => $guestNamePosition['x'],
                'guest_name_position_y' => $guestNamePosition['y'],
                'qr_position_x' => $customFields['qr_position']['x'],
                'qr_position_y' => $customFields['qr_position']['y'],
            ], $event);
        }

        if ($request->hasFile('template_image')) {
            if ($template->template_image) {
                Storage::disk('public')->delete($template->template_image);
            }
            $templateData['template_image'] = $request->file('template_image')->store('templates', 'public');
        }

        $template->update($templateData);

        return redirect()->route('invitation-templates.index', $event->id)->with('success', 'Template updated successfully!');
    }

    public function destroy(Event $event, InvitationTemplate $template)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        if ($template->event_id !== $event->id) abort(403);
        if ($template->template_image) {
            Storage::disk('public')->delete($template->template_image);
        }
        $template->delete();
        return redirect()->route('invitation-templates.index', $event->id)->with('success', 'Template deleted successfully!');
    }

    public function preview(Event $event, InvitationTemplate $template)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        if ($template->event_id !== $event->id) abort(403);
        $guests = $event->guests;
        $guest = $event->guests()
            ->when(request('guest_id'), fn ($query, $guestId) => $query->where('id', $guestId))
            ->first() ?? $event->guests()->first();
        
        if (!$guest) {
            return redirect()->route('invitation-templates.index', $event)
                ->with('error', 'Silakan tambahkan tamu terlebih dahulu untuk melihat preview');
        }
        
        return view('invitation-templates.preview', compact('event', 'template', 'guest', 'guests'));
    }

    public function sendBulkWhatsApp(Event $event, InvitationTemplate $template, WhatsAppInvitationService $whatsApp)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        if ($template->event_id !== $event->id) abort(403);

        $result = $whatsApp->sendBulk($event, $event->guests()->get(), $template);
        $sentIds = collect($result['sent'] ?? [])->pluck('guest_id')->filter()->all();

        if (!empty($sentIds)) {
            Guest::whereIn('id', $sentIds)->update([
                'invitation_sent' => true,
                'sent_at' => now(),
            ]);
        }

        $sentCount = count($result['sent'] ?? []);
        $failedCount = count($result['failed'] ?? []);

        if (!($result['success'] ?? false)) {
            return back()->with('error', $result['message'] ?? 'Gagal mengirim undangan WhatsApp.');
        }

        return back()->with('success', "Pengiriman selesai. Berhasil: {$sentCount}, gagal: {$failedCount}.");
    }

    public function showInvitation(Request $request, $eventSlug, $guestId)
    {
        $event = Event::where('slug', $eventSlug)->firstOrFail();
        $guest = Guest::findOrFail($guestId);
        
        if ($guest->event_id !== $event->id) {
            abort(403);
        }
        
        $template = $request->filled('template_id')
            ? $event->invitationTemplates()->whereKey($request->query('template_id'))->first()
            : ($event->activeTemplate() ?? $event->invitationTemplates()->latest()->first());
        
        if (!$template) {
            abort(404, 'No invitation template found');
        }
        
        $customFields = $this->templateCustomFields($template);
        $invitationType = $customFields['invitation_type'] ?? 'web';
        $rsvp = $guest->rsvp()->first();

        // if it's image type, we might want to just show the image directly, or show a basic web wrapper for the image
        // We'll use the web view for both, but render them differently inside the view.
        return view('invitation-templates.invitation-web', compact('event', 'template', 'guest', 'customFields', 'invitationType', 'rsvp'));
    }

    public function submitRsvp(Request $request, $eventSlug, $guestId)
    {
        $event = Event::where('slug', $eventSlug)->firstOrFail();
        $guest = Guest::findOrFail($guestId);
        
        if ($guest->event_id !== $event->id) {
            abort(403);
        }

        $validated = $request->validate([
            'attendance_status' => 'required|in:hadir,tidak_hadir,ragu',
            'total_person' => 'required|integer|min:1',
            'message' => 'nullable|string'
        ]);

        $rsvp = RSVP::updateOrCreate(
            ['guest_id' => $guest->id],
            [
                'attendance_status' => $validated['attendance_status'],
                'total_person' => $validated['total_person'],
                'message' => $validated['message']
            ]
        );
        
        // Update guest attending status
        $guest->update([
            'is_attending' => $validated['attendance_status'] === 'hadir'
        ]);

        return back()->with('success', 'RSVP berhasil disimpan! Terima kasih.');
    }

    public function downloadPdf(Event $event, InvitationTemplate $template, Guest $guest)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        if ($template->event_id !== $event->id) abort(403);
        if ($guest->event_id !== $event->id) abort(403);

        $customFields = $this->templateCustomFields($template);
        $invitationType = $customFields['invitation_type'] ?? 'web';

        $pdf = Pdf::loadView('invitation-templates.pdf', compact('event', 'template', 'guest', 'customFields', 'invitationType'));
        
        // 9:16 digital invitation size, aligned with Canva 1080x1920 exports.
        $pdf->setPaper([0, 0, 306.14, 544.25], 'portrait');

        return $pdf->download("Invitation_{$event->title}_{$guest->name}.pdf");
    }

    /**
     * API: Get design presets (backgrounds, fonts, colors, layouts)
     */
    public function getSimplePresets(Event $event)
    {
        if ($event->user_id !== Auth::id()) abort(403);
        return response()->json(SimpleTemplateBuilder::getPresets());
    }

    /**
     * API: Generate preview from config
     */
    public function previewSimple(Request $request, Event $event)
    {
        if ($event->user_id !== Auth::id()) abort(403);

        $config = $request->all();
        $html = SimpleTemplateBuilder::generateTemplate($config, $event);

        return response()->json([
            'html' => $html,
            'css' => SimpleTemplateBuilder::generateCss($config)
        ]);
    }
}
