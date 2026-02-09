@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <div class="addresses-header">
        <h2 class="content-title">Delivery Addresses</h2>
        <button type="button" class="btn-add-address" onclick="openAddressModal()">
            <i data-lucide="plus" width="18" height="18"></i>
            Add New Address
        </button>
    </div>

    @if ($addresses->count() > 0)
        <div class="addresses-grid">
            @foreach ($addresses as $address)
                <div class="address-card {{ $address->is_default ? 'is-default' : '' }}"
                    data-address-id="{{ $address->id }}">
                    <div class="address-card-header">
                        <div class="address-label">
                            <i data-lucide="{{ $address->label === 'Home' ? 'home' : ($address->label === 'Office' ? 'building-2' : 'map-pin') }}"
                                width="16" height="16"></i>
                            <span>{{ $address->label }}</span>
                        </div>
                        @if ($address->is_default)
                            <span class="default-badge">
                                <i data-lucide="check-circle" width="14" height="14"></i>
                                Default
                            </span>
                        @endif
                    </div>

                    <div class="address-card-body">
                        @if ($address->recipient_name)
                            <div class="address-recipient">
                                <strong>{{ $address->recipient_name }}</strong>
                                @if ($address->recipient_phone)
                                    <span class="recipient-phone">{{ $address->recipient_phone }}</span>
                                @endif
                            </div>
                        @endif

                        <div class="address-details">
                            <p class="address-line">{{ $address->address_line_1 }}</p>
                            @if ($address->address_line_2)
                                <p class="address-line">{{ $address->address_line_2 }}</p>
                            @endif
                            <p class="address-city">
                                {{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }}
                                {{ $address->postal_code }}
                            </p>
                            @if ($address->country)
                                <p class="address-country">{{ $address->country }}</p>
                            @endif
                        </div>

                        @if ($address->delivery_instructions)
                            <div class="address-instructions">
                                <i data-lucide="info" width="14" height="14"></i>
                                <span>{{ $address->delivery_instructions }}</span>
                            </div>
                        @else
                            <div class="address-instructions">
                                <i data-lucide="info" width="14" height="14"></i>
                                <span>No special instructions</span>
                            </div>
                        @endif
                    </div>

                    <div class="address-card-footer">
                        <div class="address-actions">
                            @if (!$address->is_default)
                                <button type="button" class="btn-set-default"
                                    onclick="setDefaultAddress({{ $address->id }})">
                                    Set as Default
                                </button>
                            @endif
                            <button type="button" class="btn-edit" onclick="editAddress({{ $address->id }})">
                                <i data-lucide="edit-2" width="14" height="14"></i>
                                Edit
                            </button>
                            <button type="button" class="btn-delete" onclick="deleteAddress({{ $address->id }})">
                                <i data-lucide="trash-2" width="14" height="14"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="addresses-empty">
            <div class="addresses-empty-icon">
                <i data-lucide="map-pin" width="64" height="64"></i>
            </div>
            <h3>No delivery addresses yet</h3>
            <p>Add your first delivery address to make checkout faster.</p>
            <button type="button" class="btn-add-address-large" onclick="openAddressModal()">
                <i data-lucide="plus" width="18" height="18"></i>
                Add Your First Address
            </button>
        </div>
    @endif

    <!-- Address Modal -->
    <div class="modal-overlay" id="addressModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add New Address</h3>
                <button type="button" class="modal-close" onclick="closeAddressModal()">
                    <i data-lucide="x" width="20" height="20"></i>
                </button>
            </div>

            <form id="addressForm" style="overflow: auto;">
                @csrf
                <input type="hidden" id="addressId" name="address_id" value="">

                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Label *</label>
                            <div class="label-options">
                                <button type="button" class="label-option active" data-value="Home">
                                    <i data-lucide="home" width="16" height="16"></i>
                                    Home
                                </button>
                                <button type="button" class="label-option" data-value="Office">
                                    <i data-lucide="building-2" width="16" height="16"></i>
                                    Office
                                </button>
                                <button type="button" class="label-option" data-value="Other">
                                    <i data-lucide="map-pin" width="16" height="16"></i>
                                    Other
                                </button>
                            </div>
                            <input type="hidden" name="label" id="labelInput" value="Home">
                        </div>
                    </div>

                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Recipient Name</label>
                            <input type="text" class="form-input" name="recipient_name" id="recipientName"
                                placeholder="Full name of recipient">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Recipient Phone</label>
                            <input type="tel" class="form-input" name="recipient_phone" id="recipientPhone"
                                placeholder="+998 90 123 45 67">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Street Address *</label>
                            <input type="text" class="form-input" name="address_line_1" id="addressLine1"
                                placeholder="Street address, building number" required>
                            <span class="error-message" id="addressLine1Error"></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Apartment, Suite, etc.</label>
                            <input type="text" class="form-input" name="address_line_2" id="addressLine2"
                                placeholder="Apartment, suite, unit, floor (optional)">
                        </div>
                    </div>

                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" class="form-input" name="city" id="city" placeholder="City"
                                required>
                            <span class="error-message" id="cityError"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">State / Region</label>
                            <input type="text" class="form-input" name="state" id="state"
                                placeholder="State or region">
                        </div>
                    </div>

                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-input" name="postal_code" id="postalCode"
                                placeholder="Postal / ZIP code">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-input" name="country" id="country"
                                placeholder="Country" value="Uzbekistan">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Delivery Instructions</label>
                            <textarea class="form-input form-textarea" name="delivery_instructions" id="deliveryInstructions"
                                placeholder="Gate code, landmarks, special instructions..." rows="2"></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_default" id="isDefault" value="1">
                                <span class="checkbox-custom"></span>
                                <span>Set as default address</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeAddressModal()">Cancel</button>
                    <button type="submit" class="btn-save" id="saveAddressBtn">
                        <i data-lucide="save" width="16" height="16"></i>
                        Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-container modal-sm">
            <div class="modal-header">
                <h3 class="modal-title">Delete Address</h3>
                <button type="button" class="modal-close" onclick="closeDeleteModal()">
                    <i data-lucide="x" width="20" height="20"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this address? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                <button type="button" class="btn-delete-confirm" id="confirmDeleteBtn">
                    <i data-lucide="trash-2" width="16" height="16"></i>
                    Delete
                </button>
            </div>
        </div>
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        // Store addresses data for editing
        const addressesData = @json($addresses->keyBy('id'));
        let deleteAddressId = null;
        let isEditing = false;

        // Label Options Toggle
        document.querySelectorAll('.label-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.label-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('labelInput').value = this.dataset.value;
            });
        });

        // Open Add Address Modal
        function openAddressModal() {
            isEditing = false;
            document.getElementById('modalTitle').textContent = 'Add New Address';
            document.getElementById('addressForm').reset();
            document.getElementById('addressId').value = '';
            document.getElementById('labelInput').value = 'Home';
            document.getElementById('country').value = 'Uzbekistan';

            // Reset label options
            document.querySelectorAll('.label-option').forEach(opt => opt.classList.remove('active'));
            document.querySelector('.label-option[data-value="Home"]').classList.add('active');

            // Clear errors
            clearErrors();

            document.getElementById('addressModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        // Edit Address
        function editAddress(addressId) {
            isEditing = true;
            const address = addressesData[addressId];
            if (!address) return;

            document.getElementById('modalTitle').textContent = 'Edit Address';
            document.getElementById('addressId').value = addressId;
            document.getElementById('recipientName').value = address.recipient_name || '';
            document.getElementById('recipientPhone').value = address.recipient_phone || '';
            document.getElementById('addressLine1').value = address.address_line_1 || '';
            document.getElementById('addressLine2').value = address.address_line_2 || '';
            document.getElementById('city').value = address.city || '';
            document.getElementById('state').value = address.state || '';
            document.getElementById('postalCode').value = address.postal_code || '';
            document.getElementById('country').value = address.country || 'Uzbekistan';
            document.getElementById('deliveryInstructions').value = address.delivery_instructions || '';
            document.getElementById('isDefault').checked = address.is_default;
            document.getElementById('labelInput').value = address.label;

            // Set label option
            document.querySelectorAll('.label-option').forEach(opt => {
                opt.classList.toggle('active', opt.dataset.value === address.label);
            });

            clearErrors();

            document.getElementById('addressModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        // Close Address Modal
        function closeAddressModal() {
            document.getElementById('addressModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Delete Address
        function deleteAddress(addressId) {
            deleteAddressId = addressId;
            document.getElementById('deleteModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }

        // Close Delete Modal
        function closeDeleteModal() {
            deleteAddressId = null;
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Confirm Delete
        document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
            if (!deleteAddressId) return;

            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Deleting...';

            try {
                const response = await fetch(`{{ url('dashboard/addresses') }}/${deleteAddressId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showNotification('success', data.message);
                    // Remove card from DOM
                    const card = document.querySelector(`.address-card[data-address-id="${deleteAddressId}"]`);
                    if (card) {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.remove();
                            // Check if no addresses left
                            if (document.querySelectorAll('.address-card').length === 0) {
                                location.reload();
                            }
                        }, 300);
                    }
                    closeDeleteModal();
                } else {
                    showNotification('error', data.message || 'Failed to delete address');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('error', 'An error occurred');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i data-lucide="trash-2" width="16" height="16"></i> Delete';
                lucide.createIcons();
            }
        });

        // Set Default Address
        async function setDefaultAddress(addressId) {
            try {
                const response = await fetch(`{{ url('dashboard/addresses') }}/${addressId}/default`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showNotification('success', data.message);
                    // Update UI
                    document.querySelectorAll('.address-card').forEach(card => {
                        card.classList.remove('is-default');
                        const badge = card.querySelector('.default-badge');
                        if (badge) badge.remove();

                        const setDefaultBtn = card.querySelector('.btn-set-default');
                        if (!setDefaultBtn) {
                            const actionsDiv = card.querySelector('.address-actions');
                            const editBtn = actionsDiv.querySelector('.btn-edit');
                            const newBtn = document.createElement('button');
                            newBtn.type = 'button';
                            newBtn.className = 'btn-set-default';
                            newBtn.textContent = 'Set as Default';
                            newBtn.onclick = () => setDefaultAddress(card.dataset.addressId);
                            actionsDiv.insertBefore(newBtn, editBtn);
                        }
                    });

                    // Set new default
                    const newDefaultCard = document.querySelector(`.address-card[data-address-id="${addressId}"]`);
                    if (newDefaultCard) {
                        newDefaultCard.classList.add('is-default');

                        // Add default badge
                        const header = newDefaultCard.querySelector('.address-card-header');
                        const badge = document.createElement('span');
                        badge.className = 'default-badge';
                        badge.innerHTML = '<i data-lucide="check-circle" width="14" height="14"></i> Default';
                        header.appendChild(badge);

                        // Remove set default button
                        const setDefaultBtn = newDefaultCard.querySelector('.btn-set-default');
                        if (setDefaultBtn) setDefaultBtn.remove();

                        lucide.createIcons();
                    }
                } else {
                    showNotification('error', data.message || 'Failed to update default address');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('error', 'An error occurred');
            }
        }

        // Form Submit
        document.getElementById('addressForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const btn = document.getElementById('saveAddressBtn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Saving...';

            clearErrors();

            const formData = new FormData(this);
            const addressId = document.getElementById('addressId').value;

            const url = addressId ?
                `{{ url('dashboard/addresses') }}/${addressId}` :
                '{{ route('user.dashboard.addresses.store') }}';

            const method = addressId ? 'PUT' : 'POST';

            // Convert FormData to JSON
            const jsonData = {};
            formData.forEach((value, key) => {
                if (key === 'is_default') {
                    jsonData[key] = document.getElementById('isDefault').checked;
                } else if (key !== '_token' && key !== 'address_id') {
                    jsonData[key] = value;
                }
            });

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(jsonData)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    showNotification('success', data.message);
                    closeAddressModal();
                    // Reload to show updated data
                    setTimeout(() => location.reload(), 500);
                } else {
                    if (data.errors) {
                        displayErrors(data.errors);
                    }
                    showNotification('error', data.message || 'Failed to save address');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('error', 'An error occurred');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
                lucide.createIcons();
            }
        });

        // Clear Errors
        function clearErrors() {
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('.form-input').forEach(el => el.classList.remove('is-invalid'));
        }

        // Display Errors
        function displayErrors(errors) {
            for (const [field, messages] of Object.entries(errors)) {
                const fieldName = field.replace(/_/g, '');
                const errorEl = document.getElementById(fieldName.charAt(0).toUpperCase() + fieldName.slice(1) + 'Error');
                const inputEl = document.querySelector(`[name="${field}"]`);

                if (errorEl) {
                    errorEl.textContent = messages[0];
                }
                if (inputEl) {
                    inputEl.classList.add('is-invalid');
                }
            }
        }

        // Show Notification
        function showNotification(type, message) {
            document.querySelectorAll('.notification-toast').forEach(el => el.remove());

            const notification = document.createElement('div');
            notification.className = `notification-toast notification-${type}`;
            notification.innerHTML = `
        <span>${message}</span>
        <button type="button" class="notification-close" onclick="this.parentElement.remove()">
            <i data-lucide="x" width="16" height="16"></i>
        </button>
    `;

            document.body.appendChild(notification);
            lucide.createIcons();

            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // Close modals on overlay click
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddressModal();
                closeDeleteModal();
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
@endpush
