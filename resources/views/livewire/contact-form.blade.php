<div class="relative">
    @if ($showSuccess)
        <div
            class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 shadow-lg shadow-emerald-950/20 backdrop-blur-md"
            role="status"
            wire:key="contact-success-banner"
        >
            <p class="font-medium">{{ $siteSettings->contact_success_title }}</p>
            <p class="mt-0.5 text-emerald-300/90">{{ $siteSettings->contact_success_text }}</p>
        </div>
    @endif

    <form wire:submit="submit" class="space-y-6">
        {{-- Honeypot: hidden from users, bots often fill — must stay empty --}}
        <div
            class="pointer-events-none absolute -left-[9999px] h-0 w-0 overflow-hidden opacity-0"
            aria-hidden="true"
        >
            <label for="portfolio-contact-website">{{ $siteSettings->contact_honeypot_label }}</label>
            <input
                id="portfolio-contact-website"
                type="text"
                wire:model="website"
                name="website"
                tabindex="-1"
                autocomplete="off"
            />
        </div>

        <div>
            <label for="visitor_name" class="block text-sm font-medium text-[color-mix(in_srgb,var(--text-heading),var(--text-body)35%)]">{{ $siteSettings->contact_name_label }} <span class="text-red-400">*</span></label>
            <input
                id="visitor_name"
                type="text"
                wire:model.blur="visitor_name"
                class="mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[color-mix(in_srgb,var(--bg-main),transparent_35%)] px-4 py-3 text-sm text-[var(--text-heading)] shadow-inner shadow-black/20 outline-none ring-0 transition placeholder:text-[var(--text-muted)] focus:border-[color-mix(in_srgb,var(--accent-primary),transparent_35%)] focus:ring-2 focus:ring-[color-mix(in_srgb,var(--accent-primary),transparent_80%)]"
                autocomplete="name"
            />
            @error('visitor_name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="visitor_email" class="block text-sm font-medium text-[color-mix(in_srgb,var(--text-heading),var(--text-body)35%)]">{{ $siteSettings->contact_email_label }} <span class="text-red-400">*</span></label>
            <input
                id="visitor_email"
                type="email"
                wire:model.blur="visitor_email"
                class="mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[color-mix(in_srgb,var(--bg-main),transparent_35%)] px-4 py-3 text-sm text-[var(--text-heading)] shadow-inner shadow-black/20 outline-none transition placeholder:text-[var(--text-muted)] focus:border-[color-mix(in_srgb,var(--accent-primary),transparent_35%)] focus:ring-2 focus:ring-[color-mix(in_srgb,var(--accent-primary),transparent_80%)]"
                autocomplete="email"
            />
            @error('visitor_email')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="subject" class="block text-sm font-medium text-[color-mix(in_srgb,var(--text-heading),var(--text-body)35%)]">{{ $siteSettings->contact_subject_label }} <span class="text-xs font-normal text-[var(--text-muted)]">{{ $siteSettings->contact_subject_optional_note }}</span></label>
            <input
                id="subject"
                type="text"
                wire:model.blur="subject"
                class="mt-2 w-full rounded-xl border border-[var(--border-strong)] bg-[color-mix(in_srgb,var(--bg-main),transparent_35%)] px-4 py-3 text-sm text-[var(--text-heading)] shadow-inner shadow-black/20 outline-none transition placeholder:text-[var(--text-muted)] focus:border-[color-mix(in_srgb,var(--accent-primary),transparent_35%)] focus:ring-2 focus:ring-[color-mix(in_srgb,var(--accent-primary),transparent_80%)]"
            />
            @error('subject')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="message" class="block text-sm font-medium text-[color-mix(in_srgb,var(--text-heading),var(--text-body)35%)]">{{ $siteSettings->contact_message_label }} <span class="text-red-400">*</span></label>
            <textarea
                id="message"
                wire:model.blur="message"
                rows="5"
                class="mt-2 w-full resize-y rounded-xl border border-[var(--border-strong)] bg-[color-mix(in_srgb,var(--bg-main),transparent_35%)] px-4 py-3 text-sm text-[var(--text-heading)] shadow-inner shadow-black/20 outline-none transition placeholder:text-[var(--text-muted)] focus:border-[color-mix(in_srgb,var(--accent-primary),transparent_35%)] focus:ring-2 focus:ring-[color-mix(in_srgb,var(--accent-primary),transparent_80%)]"
            ></textarea>
            @error('message')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button
                type="submit"
                class="btn-premium-primary w-full disabled:pointer-events-none disabled:opacity-60"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove wire:target="submit">{{ $siteSettings->contact_submit_btn_label }}</span>
                <span wire:loading wire:target="submit">{{ $siteSettings->contact_sending_label }}</span>
            </button>
        </div>
    </form>
</div>
