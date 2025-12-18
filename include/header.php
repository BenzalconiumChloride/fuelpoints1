<style>
    .navbar{
        position: sticky;
        top: 0;
    }
    .neuro-navbar-container {
        background: #e0e5ec;
        box-shadow:
            clamp(5px, 1vw, 9px) clamp(5px, 1vw, 9px) clamp(10px, 1.5vw, 16px) rgba(163, 177, 198, 0.6),
            clamp(-5px, -1vw, -9px) clamp(-5px, -1vw, -9px) clamp(10px, 1.5vw, 16px) rgba(255, 255, 255, 0.5);
        border-radius: clamp(10px, 1.5vw, 15px);
        padding: clamp(10px, 1.5vw, 15px) 0;
        position: relative;
    }

    .neuro-brand-text {
        color: #4a5568;
        font-weight: 600;
        font-size: clamp(1.2rem, 2vw, 1.5rem);
    }

    .neuro-icon-btn {
        width: auto;
        height: clamp(40px, 5vw, 50px);
        border-radius: clamp(8px, 1vw, 10px);
        padding: clamp(10px, 2vw, 20px);
        background: #e0e5ec;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: clamp(6px, 1vw, 10px);
        margin: 0 clamp(4px, 0.8vw, 8px);
        color: #4a5568;
        font-size: clamp(0.85rem, 1.5vw, 1rem);
        box-shadow:
            clamp(3px, 0.6vw, 5px) clamp(3px, 0.6vw, 5px) clamp(6px, 1vw, 10px) rgba(163, 177, 198, 0.6),
            clamp(-3px, -0.6vw, -5px) clamp(-3px, -0.6vw, -5px) clamp(6px, 1vw, 10px) rgba(255, 255, 255, 0.5);
        transition: all 0.3s ease;
    }

    .neuro-icon-btn svg {
        width: clamp(18px, 2.5vw, 25px);
        height: clamp(18px, 2.5vw, 25px);
        flex-shrink: 0;
    }

    .neuro-icon-btn span {
        white-space: nowrap;
    }

    .neuro-icon-btn:hover {
        box-shadow:
            inset clamp(2px, 0.4vw, 3px) clamp(2px, 0.4vw, 3px) clamp(4px, 0.8vw, 6px) rgba(163, 177, 198, 0.6),
            inset clamp(-2px, -0.4vw, -3px) clamp(-2px, -0.4vw, -3px) clamp(4px, 0.8vw, 6px) rgba(255, 255, 255, 0.5);
    }

    .neuro-avatar {
        width: clamp(35px, 5vw, 45px);
        height: clamp(35px, 5vw, 45px);
        border-radius: 50%;
        background: #e0e5ec;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: clamp(4px, 0.8vw, 8px);
        box-shadow:
            clamp(3px, 0.6vw, 5px) clamp(3px, 0.6vw, 5px) clamp(6px, 1vw, 10px) rgba(163, 177, 198, 0.6),
            clamp(-3px, -0.6vw, -5px) clamp(-3px, -0.6vw, -5px) clamp(6px, 1vw, 10px) rgba(255, 255, 255, 0.5);
        overflow: hidden;
    }

    .neuro-avatar svg {
        width: clamp(22px, 3.5vw, 30px);
        height: clamp(22px, 3.5vw, 30px);
        color: #4a5568;
    }

    .neuro-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .neuro-right-section {
        display: flex;
        align-items: center;
    }

    /* Hide text on very small screens */
    @media (max-width: 576px) {
        .neuro-icon-btn span {
            display: none;
        }

        .neuro-icon-btn {
            padding: clamp(10px, 2vw, 12px);
        }
    }

    /* Logo icon sizing */
    .neuro-brand-text svg {
        width: clamp(24px, 3vw, 30px);
        height: clamp(24px, 3vw, 30px);
    }
</style>
<nav id="navbar-main" aria-label="Primary navigation" class="navbar neuro-navbar-container sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand neuro-brand-text" href="#">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-brilliance" viewBox="0 0 16 16">
                <path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16M1 8a7 7 0 0 0 7 7 3.5 3.5 0 1 0 0-7 3.5 3.5 0 1 1 0-7 7 7 0 0 0-7 7" />
            </svg>
        </a>

        <div class="neuro-right-section">
            <a class="neuro-icon-btn" aria-label="Gasoline" title="pumpboy" onclick="window.location.href='<?php echo WEB_ROOT; ?>?page=pumpboy'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-fuel-pump" viewBox="0 0 16 16">
                    <path d="M3 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5z" />
                    <path d="M1 2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1 2 2v.5a.5.5 0 0 0 1 0V8h-.5a.5.5 0 0 1-.5-.5V4.375a.5.5 0 0 1 .5-.5h1.495c-.011-.476-.053-.894-.201-1.222a.97.97 0 0 0-.394-.458c-.184-.11-.464-.195-.9-.195a.5.5 0 0 1 0-1q.846-.002 1.412.336c.383.228.634.551.794.907.295.655.294 1.465.294 2.081v3.175a.5.5 0 0 1-.5.501H15v4.5a1.5 1.5 0 0 1-3 0V12a1 1 0 0 0-1-1v4h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1zm9 0a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v13h8z" />
                </svg>
                <span>Pump Boy</span>
            </a>

            <a class="neuro-icon-btn" aria-label="Cashier" title="cashier" onclick="window.location.href='<?php echo WEB_ROOT; ?>?page=cashier'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-cash-coin" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8m5-4a5 5 0 1 1-10 0 5 5 0 0 1 10 0" />
                    <path d="M9.438 11.944c.047.596.518 1.06 1.363 1.116v.44h.375v-.443c.875-.061 1.386-.529 1.386-1.207 0-.618-.39-.936-1.09-1.1l-.296-.07v-1.2c.376.043.614.248.671.532h.658c-.047-.575-.54-1.024-1.329-1.073V8.5h-.375v.45c-.747.073-1.255.522-1.255 1.158 0 .562.378.92 1.007 1.066l.248.061v1.272c-.384-.058-.639-.27-.696-.563h-.668zm1.36-1.354c-.369-.085-.569-.26-.569-.522 0-.294.216-.514.572-.578v1.1zm.432.746c.449.104.655.272.655.569 0 .339-.257.571-.709.614v-1.195z" />
                    <path d="M1 0a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h4.083q.088-.517.258-1H3a2 2 0 0 0-2-2V3a2 2 0 0 0 2-2h10a2 2 0 0 0 2 2v3.528c.38.34.717.728 1 1.154V1a1 1 0 0 0-1-1z" />
                    <path d="M9.998 5.083 10 5a2 2 0 1 0-3.132 1.65 6 6 0 0 1 3.13-1.567" />
                </svg>
                <span>Cashier</span>
            </a>

            <div class="neuro-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                </svg>
            </div>
        </div>
    </div>
</nav>