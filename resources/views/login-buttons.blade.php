<div style="margin-top: 24px;">
    <div style="position: relative; margin-bottom: 16px;">
        <div style="position: absolute; inset: 0; display: flex; align-items: center;">
            <div style="width: 100%; border-top: 1px solid #d1d5db;"></div>
        </div>
        <div style="position: relative; display: flex; justify-content: center; font-size: 14px;">
            <span style="padding: 0 8px; background: white; color: #6b7280;">
                или через соцсеть
            </span>
        </div>
    </div>

    <a href="{{ route('social-auth.yandex.redirect') }}"
       style="display: flex; align-items: center; justify-content: center; width: 100%; padding: 10px 16px; font-size: 14px; font-weight: 500; color: white; background: #ef4444; border-radius: 8px; text-decoration: none; transition: background 0.2s;"
       onmouseover="this.style.background='#dc2626'"
       onmouseout="this.style.background='#ef4444'">
        <svg style="width: 20px; height: 20px; margin-right: 8px;" viewBox="0 0 24 24" fill="currentColor">
            <path d="M13.5 22H11V14.5H8.5L13.5 2H16V9.5H18.5L13.5 22Z"/>
        </svg>
        Войти через Яндекс
    </a>
</div>