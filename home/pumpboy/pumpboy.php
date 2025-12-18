<?php
echo "<!-- DEBUG pumpboy.php START -->";

$pumpView = $_GET['pump'] ?? null;
echo "<!-- DEBUG pumpboy.php: pumpView=" . ($pumpView ?? 'null') . " -->";

$allowedPumpViews = [
    'pump-a' => 'pump-a.php',
    'pump-b' => 'pump-b.php',
];

if ($pumpView && array_key_exists($pumpView, $allowedPumpViews)) {
    echo "<!-- DEBUG pumpboy.php: including pump file " . $allowedPumpViews[$pumpView] . " -->";
    include __DIR__ . '/' . $allowedPumpViews[$pumpView];
} else {
    echo "<!-- DEBUG pumpboy.php: showing dashboard -->";
?>

    <link rel="stylesheet" href="<?php echo WEB_ROOT; ?>home/pumpboy/css/cards.css">
    <div class="container-fluid mt-4">
        <div class="row mt-4 mb-4">
            <!-- Card 1 - Regular -->
            <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
                <div class="fuel-card mb-3" style="background-color:#25B99A">
                    <div class="fuel-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <rect x="6" y="4" width="8" height="6" rx="1" />
                            <path d="M6 4 L6 20 L14 20 L14 4" />
                            <path d="M14 8 L16 8 L16 14 C16 15 17 16 18 16 C19 16 20 15 20 14 L20 8 L19 8" />
                            <circle cx="18" cy="6" r="1" />
                            <line x1="4" y1="20" x2="16" y2="20" />
                        </svg>
                    </div>
                    <h3 class="fuel-type">Regular</h3>
                    <p class="fuel-amount">2000/14,000L</p>

                    <div class="percentage-circle">
                        <div class="percentage-value">14.29%</div>
                        <div class="percentage-label">LEFT</div>
                    </div>
                </div>
            </div>

            <!-- Card 2 - Premium -->
            <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
                <div class="fuel-card mb-3" style="background-color:#FFAF01">
                    <div class="fuel-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <rect x="6" y="4" width="8" height="6" rx="1" />
                            <path d="M6 4 L6 20 L14 20 L14 4" />
                            <path d="M14 8 L16 8 L16 14 C16 15 17 16 18 16 C19 16 20 15 20 14 L20 8 L19 8" />
                            <circle cx="18" cy="6" r="1" />
                            <line x1="4" y1="20" x2="16" y2="20" />
                        </svg>
                    </div>
                    <h3 class="fuel-type">Premium</h3>
                    <p class="fuel-amount">3500/12,000L</p>

                    <div class="percentage-circle">
                        <div class="percentage-value">29.17%</div>
                        <div class="percentage-label">LEFT</div>
                    </div>
                </div>
            </div>

            <!-- Card 3 - Diesel -->
            <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
                <div class="fuel-card mb-3" style="background-color:#C65505">
                    <div class="fuel-icon">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <rect x="6" y="4" width="8" height="6" rx="1" />
                            <path d="M6 4 L6 20 L14 20 L14 4" />
                            <path d="M14 8 L16 8 L16 14 C16 15 17 16 18 16 C19 16 20 15 20 14 L20 8 L19 8" />
                            <circle cx="18" cy="6" r="1" />
                            <line x1="4" y1="20" x2="16" y2="20" />
                        </svg>
                    </div>
                    <h3 class="fuel-type">Diesel</h3>
                    <p class="fuel-amount">5000/15,000L</p>

                    <div class="percentage-circle">
                        <div class="percentage-value">33.33%</div>
                        <div class="percentage-label">LEFT</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-3 col-md-3 col-sm-12 mb-3">
                <div class="card bg-primary shadow-soft border-light">
                    <div class="row align-items-center p-3">
                        <div class="col-lg-10 col-md-8">
                            <h6 class="mb-0" style="font-size: clamp(1rem, 1vw, 1rem);">#of Vehicles Fueled</h6>
                            <h3 style="font-size: clamp(1.5rem, 2vw, 1.5rem);"><b>24</b></h3>
                            <strong style="font-size: clamp(0.8rem, 1vw, 0.8rem);">24 Hour Period</strong>
                        </div>
                        <div class="col-lg-2 col-md-4 text-right align-self-start font-weight-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: clamp(14px, 2.5vw, 18px); height: clamp(14px, 2.5vw, 18px);" fill="currentColor" class="bi bi-car-front-fill" viewBox="0 0 16 16">
                                <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679q.05.242.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848ZM3 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2m10 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2M6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2zM2.906 5.189a.51.51 0 0 0 .497.731c.91-.073 3.35-.17 4.597-.17s3.688.097 4.597.17a.51.51 0 0 0 .497-.731l-.956-1.913A.5.5 0 0 0 11.691 3H4.309a.5.5 0 0 0-.447.276L2.906 5.19Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-12 mb-3">
                <div class="card bg-primary shadow-soft border-light">
                    <div class="row align-items-center p-3">
                        <div class="col-lg-10 col-md-8">
                            <h6 class="mb-0" style="font-size: clamp(1rem, 1vw, 1rem);">Fuel Dispense</h6>
                            <h3 style="font-size: clamp(1.5rem, 2vw, 1.5rem);"><b>1,500 L</b></h3>
                            <strong style="font-size: clamp(0.8rem, 1vw, 0.8rem);">24 Hour Period</strong>
                        </div>
                        <div class="col-lg-2 col-md-4 text-right align-self-start font-weight-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: clamp(14px, 2.5vw, 18px); height: clamp(14px, 2.5vw, 18px);" fill="currentColor" class="bi bi-car-front-fill" viewBox="0 0 16 16">
                                <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679q.05.242.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848ZM3 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2m10 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2M6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2zM2.906 5.189a.51.51 0 0 0 .497.731c.91-.073 3.35-.17 4.597-.17s3.688.097 4.597.17a.51.51 0 0 0 .497-.731l-.956-1.913A.5.5 0 0 0 11.691 3H4.309a.5.5 0 0 0-.447.276L2.906 5.19Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-12 mb-3">
                <div class="card bg-primary shadow-soft border-light">
                    <div class="row align-items-center p-3">
                        <div class="col-lg-10 col-md-8">
                            <h6 class="mb-0" style="font-size: clamp(1rem, 1vw, 1rem);">Today's Revenue</h6>
                            <h3 style="font-size: clamp(1.5rem, 2vw, 1.5rem);"><b>60,000</b></h3>
                            <strong style="font-size: clamp(0.8rem, 1vw, 0.8rem);">24 Hour Period</strong>
                        </div>
                        <div class="col-lg-2 col-md-4 text-right align-self-start font-weight-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: clamp(14px, 2.5vw, 18px); height: clamp(14px, 2.5vw, 18px);" fill="currentColor" class="bi bi-cash-coin" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8m5-4a5 5 0 1 1-10 0 5 5 0 0 1 10 0" />
                                <path d="M9.438 11.944c.047.596.518 1.06 1.363 1.116v.44h.375v-.443c.875-.061 1.386-.529 1.386-1.207 0-.618-.39-.936-1.09-1.1l-.296-.07v-1.2c.376.043.614.248.671.532h.658c-.047-.575-.54-1.024-1.329-1.073V8.5h-.375v.45c-.747.073-1.255.522-1.255 1.158 0 .562.378.92 1.007 1.066l.248.061v1.272c-.384-.058-.639-.27-.696-.563h-.668zm1.36-1.354c-.369-.085-.569-.26-.569-.522 0-.294.216-.514.572-.578v1.1zm.432.746c.449.104.655.272.655.569 0 .339-.257.571-.709.614v-1.195z" />
                                <path d="M1 0a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h4.083q.088-.517.258-1H3a2 2 0 0 0-2-2V3a2 2 0 0 0 2-2h10a2 2 0 0 0 2 2v3.528c.38.34.717.728 1 1.154V1a1 1 0 0 0-1-1z" />
                                <path d="M9.998 5.083 10 5a2 2 0 1 0-3.132 1.65 6 6 0 0 1 3.13-1.567" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-12 mb-3">
                <div class="card bg-primary shadow-soft border-light">
                    <div class="row align-items-center p-3">
                        <div class="col-lg-10 col-md-8">
                            <h6 class="mb-0" style="font-size: clamp(1rem, 1vw, 1rem);">Total Revenue</h6>
                            <h3 style="font-size: clamp(1.5rem, 2vw, 1.5rem);"><b>1,000,000</b></h3>
                            <strong style="font-size: clamp(0.8rem, 1vw, 0.8rem);">24 Hour Period</strong>
                        </div>
                        <div class="col-lg-2 col-md-4 text-right align-self-start font-weight-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: clamp(14px, 2.5vw, 18px); height: clamp(14px, 2.5vw, 18px);" fill="currentColor" class="bi bi-cash-coin" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8m5-4a5 5 0 1 1-10 0 5 5 0 0 1 10 0" />
                                <path d="M9.438 11.944c.047.596.518 1.06 1.363 1.116v.44h.375v-.443c.875-.061 1.386-.529 1.386-1.207 0-.618-.39-.936-1.09-1.1l-.296-.07v-1.2c.376.043.614.248.671.532h.658c-.047-.575-.54-1.024-1.329-1.073V8.5h-.375v.45c-.747.073-1.255.522-1.255 1.158 0 .562.378.92 1.007 1.066l.248.061v1.272c-.384-.058-.639-.27-.696-.563h-.668zm1.36-1.354c-.369-.085-.569-.26-.569-.522 0-.294.216-.514.572-.578v1.1zm.432.746c.449.104.655.272.655.569 0 .339-.257.571-.709.614v-1.195z" />
                                <path d="M1 0a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h4.083q.088-.517.258-1H3a2 2 0 0 0-2-2V3a2 2 0 0 0 2-2h10a2 2 0 0 0 2 2v3.528c.38.34.717.728 1 1.154V1a1 1 0 0 0-1-1z" />
                                <path d="M9.998 5.083 10 5a2 2 0 1 0-3.132 1.65 6 6 0 0 1 3.13-1.567" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">

            <div class="col-lg-6 col-md-6 col-sm-12">
                <div
                    class="btn btn-primary align-items-center d-flex justify-content-center"
                    style="height: 350px; cursor: pointer;"
                    onclick="window.location.href='<?php echo WEB_ROOT; ?>?page=pumpboy&pump=pump-a'">
                    <div class="p-4 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="pump-icon gradient-icon" viewBox="0 0 16 16">
                            <path d="M1.333 2.667C1.333 1.194 4.318 0 8 0s6.667 1.194 6.667 2.667V4c0 1.473-2.985 2.667-6.667 2.667S1.333 5.473 1.333 4z" />
                            <path d="M1.333 6.334v3C1.333 10.805 4.318 12 8 12s6.667-1.194 6.667-2.667V6.334a6.5 6.5 0 0 1-1.458.79C11.81 7.684 9.967 8 8 8s-3.809-.317-5.208-.876a6.5 6.5 0 0 1-1.458-.79z" />
                            <path d="M14.667 11.668a6.5 6.5 0 0 1-1.458.789c-1.4.56-3.242.876-5.21.876-1.966 0-3.809-.316-5.208-.876a6.5 6.5 0 0 1-1.458-.79v1.666C1.333 14.806 4.318 16 8 16s6.667-1.194 6.667-2.667z" />
                        </svg>
                        <h2 class="gradient-text" style="font-weight:bold; margin: 0;">Pump A</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">
                <div
                    class="btn btn-primary align-items-center d-flex justify-content-center"
                    style="height: 350px; cursor: pointer;"
                    onclick="window.location.href='<?php echo WEB_ROOT; ?>?page=pumpboy&pump=pump-b'">
                    <div class="p-4 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="pump-icon gradient-icon" viewBox="0 0 16 16">
                            <path d="M1.333 2.667C1.333 1.194 4.318 0 8 0s6.667 1.194 6.667 2.667V4c0 1.473-2.985 2.667-6.667 2.667S1.333 5.473 1.333 4z" />
                            <path d="M1.333 6.334v3C1.333 10.805 4.318 12 8 12s6.667-1.194 6.667-2.667V6.334a6.5 6.5 0 0 1-1.458.79C11.81 7.684 9.967 8 8 8s-3.809-.317-5.208-.876a6.5 6.5 0 0 1-1.458-.79z" />
                            <path d="M14.667 11.668a6.5 6.5 0 0 1-1.458.789c-1.4.56-3.242.876-5.21.876-1.966 0-3.809-.316-5.208-.876a6.5 6.5 0 0 1-1.458-.79v1.666C1.333 14.806 4.318 16 8 16s6.667-1.194 6.667-2.667z" />
                        </svg>
                        <h2 class="gradient-text" style="font-weight:bold; margin: 0;">Pump B</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
}
?>