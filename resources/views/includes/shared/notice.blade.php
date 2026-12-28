{{-- A short message on top of any page, see App\Support\FriendlyError --}}
@if (session('notice'))
    <div role="alert" data-notice
        style="position: fixed; z-index: 2000; top: 16px; left: 50%; transform: translateX(-50%); display: flex; align-items: center; gap: 12px; width: max-content; max-width: calc(100vw - 32px); padding: 12px 12px 12px 18px; border-radius: 12px; background: #fffbeb; color: #78350f; border: 1px solid #fcd34d; box-shadow: 0 10px 30px rgba(0, 0, 0, .2); font-size: 15px; line-height: 1.5;">
        <span>{{ session('notice') }}</span>
        <button type="button" aria-label="Close" onclick="this.parentElement.remove()"
            style="flex: none; width: 44px; height: 44px; border: 0; border-radius: 8px; background: transparent; color: inherit; font-size: 22px; line-height: 1; cursor: pointer;">&times;</button>
    </div>
@endif
