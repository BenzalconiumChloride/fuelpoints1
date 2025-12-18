<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>home/pumpboy/css/pump.css">
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <button class="btn btn-pill btn-primary" type="button" onclick="window.location.href='<?php echo WEB_ROOT; ?>?page=pumpboy'">
                <span class="mr-1"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-arrow-return-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M14.5 1.5a.5.5 0 0 1 .5.5v4.8a2.5 2.5 0 0 1-2.5 2.5H2.707l3.347 3.346a.5.5 0 0 1-.708.708l-4.2-4.2a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 8.3H12.5A1.5 1.5 0 0 0 14 6.8V2a.5.5 0 0 1 .5-.5" />
                    </svg></span></span>
                Back
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-2 col-md-3 col-sm-12 mb-5">
            <div class="card bg-primary border-light shadow-soft p-2 d-flex justify-content-center align-items-center">
                <h2 class="h1 progress-tooltip rounded p-2 mb-4">
                    <span class="font-weight-bold text-gradient" style="font-size: clamp(30px, 4vw, 20px);">Pump A</span>
                </h2>

                <div class="btn btn-primary fuel-premium-card d-flex flex-column align-items-center justify-content-center text-center mb-4" style="background-color: #FF4C2D;">
                    <div class="fuel-icon-wrapper mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-fuel-pump" viewBox="0 0 16 16">
                            <path d="M3 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5z" />
                            <path d="M1 2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1 2 2v.5a.5.5 0 0 0 1 0V8h-.5a.5.5 0 0 1-.5-.5V4.375a.5.5 0 0 1 .5-.5h1.495c-.011-.476-.053-.894-.201-1.222a.97.97 0 0 0-.394-.458c-.184-.11-.464-.195-.9-.195a.5.5 0 0 1 0-1q.846-.002 1.412.336c.383.228.634.551.794.907.295.655.294 1.465.294 2.081v3.175a.5.5 0 0 1-.5.501H15v4.5a1.5 1.5 0 0 1-3 0V12a1 1 0 0 0-1-1v4h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1zm9 0a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v13h8z" />
                        </svg>
                    </div>

                    <h6 class="fuel-type-label">Premium</h6>

                    <p class="fuel-quantity-text">2000L Left</p>

                    <p class="fuel-price-display">₱65/L</p>
                </div>

                <div class="btn btn-primary fuel-premium-card d-flex flex-column align-items-center justify-content-center text-center mb-4" style="background-color: #FFAF01;">
                    <div class="fuel-icon-wrapper mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-fuel-pump" viewBox="0 0 16 16">
                            <path d="M3 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5z" />
                            <path d="M1 2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1 2 2v.5a.5.5 0 0 0 1 0V8h-.5a.5.5 0 0 1-.5-.5V4.375a.5.5 0 0 1 .5-.5h1.495c-.011-.476-.053-.894-.201-1.222a.97.97 0 0 0-.394-.458c-.184-.11-.464-.195-.9-.195a.5.5 0 0 1 0-1q.846-.002 1.412.336c.383.228.634.551.794.907.295.655.294 1.465.294 2.081v3.175a.5.5 0 0 1-.5.501H15v4.5a1.5 1.5 0 0 1-3 0V12a1 1 0 0 0-1-1v4h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1zm9 0a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v13h8z" />
                        </svg>
                    </div>

                    <h6 class="fuel-type-label">Regular</h6>

                    <p class="fuel-quantity-text">2000L Left</p>

                    <p class="fuel-price-display">₱55/L</p>
                </div>

                <div class="btn btn-primary fuel-premium-card d-flex flex-column align-items-center justify-content-center text-center mb-4" style="background-color: #25B99A;">
                    <div class="fuel-icon-wrapper mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-fuel-pump" viewBox="0 0 16 16">
                            <path d="M3 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5z" />
                            <path d="M1 2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1 2 2v.5a.5.5 0 0 0 1 0V8h-.5a.5.5 0 0 1-.5-.5V4.375a.5.5 0 0 1 .5-.5h1.495c-.011-.476-.053-.894-.201-1.222a.97.97 0 0 0-.394-.458c-.184-.11-.464-.195-.9-.195a.5.5 0 0 1 0-1q.846-.002 1.412.336c.383.228.634.551.794.907.295.655.294 1.465.294 2.081v3.175a.5.5 0 0 1-.5.501H15v4.5a1.5 1.5 0 0 1-3 0V12a1 1 0 0 0-1-1v4h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1zm9 0a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v13h8z" />
                        </svg>
                    </div>

                    <h6 class="fuel-type-label">Diesel</h6>

                    <p class="fuel-quantity-text">2000L Left</p>

                    <p class="fuel-price-display">₱50/L</p>
                </div>
            </div>
        </div>

        <div class="col-lg-10 col-md-9 col-sm-12 mb-5">
            <div class="card bg-primary border-light shadow-soft">
                <div class="diesel-header">
                    <svg class="diesel-icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5z" />
                        <path d="M1 2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1 2 2v.5a.5.5 0 0 0 1 0V8h-.5a.5.5 0 0 1-.5-.5V4.375a.5.5 0 0 1 .5-.5h1.495c-.011-.476-.053-.894-.201-1.222a.97.97 0 0 0-.394-.458c-.184-.11-.464-.195-.9-.195a.5.5 0 0 1 0-1q.846-.002 1.412.336c.383.228.634.551.794.907.295.655.294 1.465.294 2.081v3.175a.5.5 0 0 1-.5.501H15v4.5a1.5 1.5 0 0 1-3 0V12a1 1 0 0 0-1-1v4h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1zm9 0a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v13h8z" />
                    </svg>
                    <h1 class="diesel-title">Diesel</h1>
                </div>

                <!-- Toggle Buttons -->
                <div class="diesel-toggle-container">
                    <button class="diesel-toggle-btn active" onclick="toggleUnit(this, 'peso')">
                        Amount in Peso
                    </button>
                    <button class="diesel-toggle-btn" onclick="toggleUnit(this, 'liter')">
                        Amount in Liter
                    </button>
                </div>

                <!-- Amount Grid -->
                <div class="diesel-amount-grid" id="amountGrid">
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">50</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">100</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">150</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">200</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">250</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">300</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">350</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">400</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">450</button>
                    <button class="diesel-amount-btn" onclick="selectAmount(this)">Other</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Amount Selection Modal -->
<div class="modal fade" id="amountModal" tabindex="-1" aria-labelledby="amountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="amountModalLabel">Selected Amount</h5>
            </div>
            <div class="modal-body" id="modalBodyContent">
                <!-- Content filled by JS -->
            </div>
            <hr style="border-top: 3px solid black; margin: 20px;">
            <div class="col-12 d-flex justify-content-between mb-3">
                <div class="col-6">
                    <button type="button" class="btn btn-border w-100" id="closeModalBtn">Cancel</button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-confirm text-white w-100" id="confirmAmountBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentFuelType = 'diesel';
    let currentUnit = 'peso';

    // For modal confirmation
    let selectedAmountValue = null;
    let selectedFuelType = null;
    let selectedUnit = null;

    // Bootstrap modal instance (will be initialized on load)
    let amountModalInstance = null;

    // Fuel prices per liter
    const fuelPrices = {
        premium: 65,
        regular: 55,
        diesel: 50
    };

    // Amount presets for each unit
    const amounts = {
        peso: [50, 100, 150, 200, 250, 300, 350, 400, 450],
        liter: [1, 2, 3, 4, 5, 6, 7, 8, 9]
    };

    function switchFuelType(fuelType) {
        currentFuelType = fuelType;

        // Update active fuel card
        document.querySelectorAll('.fuel-premium-card').forEach(card => {
            card.style.opacity = '0.6';
            card.style.transform = 'scale(0.95)';
            card.style.boxShadow = '0 20px 60px rgba(0, 0, 0, 0.3)';
        });

        // Highlight selected card
        const selectedCard = document.querySelector(`.fuel-premium-card.fueltype-${fuelType}`);
        if (selectedCard) {
            selectedCard.style.opacity = '1';
            selectedCard.style.transform = 'scale(1)';
            selectedCard.style.boxShadow = '0 0 0 3px #8b5cf6, 0 20px 60px rgba(0, 0, 0, 0.3)';
        }

        // Update main header title
        const titleElement = document.querySelector('.diesel-title');
        if (titleElement) {
            titleElement.textContent = fuelType.charAt(0).toUpperCase() + fuelType.slice(1);
        }

        // Update header background based on fuel type
        const headerElement = document.querySelector('.diesel-header');
        if (headerElement) {
            if (fuelType === 'premium') {
                headerElement.style.background = 'linear-gradient(135deg, #ff6b35 0%, #f7453d 100%)';
            } else if (fuelType === 'regular') {
                headerElement.style.background = 'linear-gradient(135deg, #FFAF01 0%, #FF8C00 100%)';
            } else if (fuelType === 'diesel') {
                headerElement.style.background = 'linear-gradient(135deg, #20c997 0%, #17a2b8 100%)';
            }
        }

        // Update diesel-amount-btn text color based on fuel type
        const amountButtons = document.querySelectorAll('.diesel-amount-btn');
        amountButtons.forEach(btn => {
            if (fuelType === 'premium') {
                btn.style.color = '#f7453d';
            } else if (fuelType === 'regular') {
                btn.style.color = '#FF8C00';
            } else if (fuelType === 'diesel') {
                btn.style.color = '#17a2b8';
            }
        });

        const confirmButtons = document.querySelectorAll('.btn-confirm');
        confirmButtons.forEach(btn => {
            if (fuelType === 'premium') {
                btn.style.background = '#f7453d';
            } else if (fuelType === 'regular') {
                btn.style.background = '#FF8C00';
            } else if (fuelType === 'diesel') {
                btn.style.background = '#17a2b8';
            }
        });

        // Update toggle button colors
        updateToggleColors();

        // Update amount buttons
        updateAmountButtons();

        console.log('Switched to:', fuelType);
    }

    function updateToggleColors() {
        const toggleButtons = document.querySelectorAll('.diesel-toggle-btn');

        toggleButtons.forEach(btn => {
            if (btn.classList.contains('active')) {
                if (currentFuelType === 'premium') {
                    btn.style.background = 'linear-gradient(135deg, #ff6b35 0%, #f7453d 100%)';
                } else if (currentFuelType === 'regular') {
                    btn.style.background = 'linear-gradient(135deg, #FFAF01 0%, #FF8C00 100%)';
                } else if (currentFuelType === 'diesel') {
                    btn.style.background = 'linear-gradient(135deg, #20c997 0%, #17a2b8 100%)';
                }
                btn.style.color = 'white';
            }
        });
    }

    function toggleUnit(button, unit) {
        // Remove active class from all toggle buttons
        document.querySelectorAll('.diesel-toggle-btn').forEach(btn => {
            btn.classList.remove('active');
            btn.style.background = '#f8f9fa';
            btn.style.color = '#6c757d';
        });

        // Add active class to clicked button
        button.classList.add('active');

        // Update current unit
        currentUnit = unit;

        // Apply color based on fuel type
        if (currentFuelType === 'premium') {
            button.style.background = 'linear-gradient(135deg, #ff6b35 0%, #f7453d 100%)';
        } else if (currentFuelType === 'regular') {
            button.style.background = 'linear-gradient(135deg, #FFAF01 0%, #FF8C00 100%)';
        } else if (currentFuelType === 'diesel') {
            button.style.background = 'linear-gradient(135deg, #20c997 0%, #17a2b8 100%)';
        }
        button.style.color = 'white';

        // Update the amount buttons
        updateAmountButtons();

        console.log('Selected unit:', unit);
    }

    function updateAmountButtons() {
        const grid = document.getElementById('amountGrid');
        if (!grid) return;

        const buttons = grid.querySelectorAll('.diesel-amount-btn');

        // Update each button except the "Other" button
        buttons.forEach((btn, index) => {
            if (btn.textContent.trim() !== 'Other' && index < amounts[currentUnit].length) {
                btn.textContent = amounts[currentUnit][index];
                btn.classList.remove('selected');
            }
        });
    }

    function selectAmount(button) {
        // Validate fuel type
        if (!['premium', 'regular', 'diesel'].includes(currentFuelType)) {
            Swal.fire({
                icon: 'warning',
                title: 'Fuel Type Not Selected',
                text: 'Please select a fuel type first.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Highlight selected button
        document.querySelectorAll('.diesel-amount-btn').forEach(btn => {
            btn.classList.remove('selected');
        });
        button.classList.add('selected');

        const amountText = button.textContent.trim();
        const pricePerLiter = fuelPrices[currentFuelType];
        const fuelName = currentFuelType.charAt(0).toUpperCase() + currentFuelType.slice(1);
        const today = new Date();
        const dateStr = today.toISOString().slice(0, 10).replace(/-/g, '');
        const transactionNumber = `${dateStr}-${('00000' + (Math.floor(Math.random() * 90000) + 1)).slice(-5)}`;


        // Save context for confirm action
        selectedAmountValue = amountText;
        selectedFuelType = currentFuelType;
        selectedUnit = currentUnit;

        let title = '';
        let body = '';

        if (amountText === 'Other') {
            title = `Custom Amount for ${transactionNumber}`;
            body = `<p>You chose to enter a custom amount in ${currentUnit === 'peso' ? 'Philippine Pesos (₱)' : 'Liters (L)'}</p>`;
        } else {
            const amountNum = parseFloat(amountText);
            if (currentUnit === 'peso') {
                const liters = (amountNum / pricePerLiter).toFixed(2);
                title = `Transaction# ${transactionNumber}`;
                body = `
                    <div class="row mb-2">
                        <div class="col-3">
                            <label>Date:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" class="form-control" value="${today.toLocaleDateString()}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-3">
                            <label>Vehicle plate #:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Enter plate number">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-3">
                            <label>Product:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" class="form-control" value="${fuelName}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-3">
                            <label>Price/L:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" class="form-control" value="₱${pricePerLiter}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-3">
                            <label>Amount:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" class="form-control" value="₱${amountNum}">
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-3">
                            <label>Pump boy ID:</label>
                        </div>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Tap here">
                        </div>
                    </div>
                `;
            } else {
                const peso = (amountNum * pricePerLiter).toFixed(2);
                title = `${amountNum}L of ${fuelName}`;
                body = `<p>This will cost you <strong>₱${peso}</strong>.</p>`;
            }
        }

        // Update modal content
        document.getElementById('amountModalLabel').textContent = title;
        document.getElementById('modalBodyContent').innerHTML = body;

        // ✅ Use the pre-initialized modal instance — NOT a new one!
        amountModalInstance.show();
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap modal once
        const modalElement = document.getElementById('amountModal');
        if (modalElement) {
            amountModalInstance = new bootstrap.Modal(modalElement);
        }

        // Add fuel type classes to cards for identification
        const fuelCards = document.querySelectorAll('.fuel-premium-card');
        if (fuelCards.length >= 3) {
            fuelCards[0].classList.add('fueltype-premium');
            fuelCards[1].classList.add('fueltype-regular');
            fuelCards[2].classList.add('fueltype-diesel');

            // Make cards clickable
            fuelCards.forEach(card => card.style.cursor = 'pointer');

            fuelCards[0].onclick = () => switchFuelType('premium');
            fuelCards[1].onclick = () => switchFuelType('regular');
            fuelCards[2].onclick = () => switchFuelType('diesel');

            // Initialize with a valid fuel type (not empty string!)
            switchFuelType('');
        }

        // Handle Confirm button in modal
        const confirmBtn = document.getElementById('confirmAmountBtn');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                amountModalInstance.hide();

                if (selectedAmountValue === 'Other') {
                    Swal.fire({
                        title: 'Enter Custom Amount',
                        input: 'number',
                        inputLabel: `Amount in ${selectedUnit === 'peso' ? '₱' : 'Liters'}`,
                        inputPlaceholder: `e.g. ${selectedUnit === 'peso' ? '200' : '5'}`,
                        showCancelButton: true,
                        inputValidator: (value) => {
                            const num = parseFloat(value);
                            if (!value || num <= 0 || isNaN(num)) {
                                return 'Please enter a valid positive number';
                            }
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const customValue = parseFloat(result.value);
                            const fuelName = selectedFuelType.charAt(0).toUpperCase() + selectedFuelType.slice(1);
                            Swal.fire('Success!', `Transaction Created Successfully! Please Direct the customer to the cashier`, 'success');
                        }
                    });
                } else {
                    const fuelName = selectedFuelType.charAt(0).toUpperCase() + selectedFuelType.slice(1);
                    let message = '';
                    if (selectedUnit === 'peso') {
                        const liters = (parseFloat(selectedAmountValue) / fuelPrices[selectedFuelType]).toFixed(2);
                        message = `Transaction Created Successfully! Please Direct the customer to the cashier`;
                    } else {
                        const peso = (parseFloat(selectedAmountValue) * fuelPrices[selectedFuelType]).toFixed(2);
                        message = `Transaction Created Successfully! Please Direct the customer to the cashier`;
                    }
                    Swal.fire('Success!', message, 'success');
                }
            });
        }
    });
    // Add this OUTSIDE the event listener — at the top level
    function closeModalAndReset() {
        if (typeof amountModalInstance !== 'undefined' && amountModalInstance) {
            amountModalInstance.hide();
            // Optional: reset content
            document.getElementById('modalBodyContent').innerHTML = '';
            document.getElementById('amountModalLabel').textContent = 'Selected Amount';
        }
    }

    // Then attach the button click
    document.getElementById('closeModalBtn').addEventListener('click', function() {
        closeModalAndReset();
    });
</script>