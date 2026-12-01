let contactLocationPage = 1;
let contactLocationPerPage = 10;
let contactLocationData = [];

function escapeHtml(value) {
    if (value === null || value === undefined) {
        return '';
    }
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function resetContactLocationForm() {
    const form = document.getElementById('contactLocationForm');
    if (form) {
        form.reset();
    }
    $('#contact_edit_id').val('');
    $('#status').val('1');
    $('#contactLocationForm .is-invalid').removeClass('is-invalid');
    $('#contactLocationForm .invalid-feedback').empty();
}

function openContactLocationModal(id = false) {
    resetContactLocationForm();
    const modal = $('#contactLocationModal');
    modal.find('.head').text(id ? 'Edit Contact Location' : 'Add Contact Location');
    toggleModal('contactLocationModal', true);

    if (id) {
        fetch(App.getSiteurl() + 'admin/contact-locations/edit/' + encodeURIComponent(id))
            .then(res => res.json())
            .then(response => {
                if (response && response.success && response.data) {
                    const row = response.data;
                    $('#contact_edit_id').val(row.encrypted_id || id);
                    $('#brand_name').val(row.brand_name || '');
                    $('#title').val(row.title || '');
                    $('#location').val(row.location || '');
                    $('#contact_number').val(row.contact_number || '');
                    $('#address').val(row.address || '');
                    $('#address_id').val(row.address_id || '');
                    $('#status').val(String(row.status ?? '1'));
                } else {
                    toastr.error((response && response.message) ? response.message : 'Unable to load entry.');
                    toggleModal('contactLocationModal', false);
                }
            })
            .catch(() => {
                toastr.error('Failed to fetch contact location details.');
                toggleModal('contactLocationModal', false);
            });
    }
}

function loadContactLocations() {
    const search = $('#searchContactLocationInput').val() || '';
    const status = $('#filterContactLocationStatus').val() || 'all';

    $.ajax({
        url: App.getSiteurl() + 'admin/contact-locations/data',
        method: 'POST',
        data: { search: search, status: status },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                contactLocationData = response.result || [];
                const totalPages = Math.max(1, Math.ceil(contactLocationData.length / contactLocationPerPage));
                if (contactLocationPage > totalPages) {
                    contactLocationPage = totalPages;
                }
                renderContactLocationsTable();
            } else {
                contactLocationData = [];
                renderContactLocationsTable(response.message);
            }
        },
        error: function () {
            toastr.error('Failed to load contact locations.');
        }
    });
}

function renderContactLocationsTable(errorMsg = '') {
    let html = '';

    if (!contactLocationData || contactLocationData.length === 0) {
        html = `
            <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-700">No Contact Locations found</h3>
                <p class="text-gray-500 mt-1">${escapeHtml(errorMsg || 'Try adjusting your search or add a new entry.')}</p>
            </div>
        `;
        $('#contactLocationsTable').html(html);
        return;
    }

    const start = (contactLocationPage - 1) * contactLocationPerPage;
    const end = start + contactLocationPerPage;
    const paginated = contactLocationData.slice(start, end);
    const perms = window.CONTACT_LOCATION_PERMS || { canEdit: false, canDelete: false };

    html += `
        <div class="overflow-x-auto w-full">
            <table class="min-w-full border border-gray-200 divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">S/N</th>
                        <th class="px-4 py-3 text-left font-medium">Brand Name</th>
                        <th class="px-4 py-3 text-left font-medium">Title</th>
                        <th class="px-4 py-3 text-left font-medium">Location</th>
                        <th class="px-4 py-3 text-left font-medium">Contact Number</th>
                        <th class="px-4 py-3 text-left font-medium">Address</th>
                        <th class="px-4 py-3 text-left font-medium">Address ID</th>
                        <th class="px-4 py-3 text-center font-medium">Status</th>
                        <th class="px-4 py-3 text-center font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
    `;

    paginated.forEach(function (item, idx) {
        const isActive = Number(item.status) === 1;
        const statusBadge = isActive
            ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
            : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';

        const toggleBtn = perms.canEdit
            ? `<button type="button" onclick="toggleContactLocationStatus('${escapeHtml(item.encrypted_id)}')" class="btn btn-sm ${isActive ? 'btn-warning text-dark' : 'btn-success'}">${isActive ? 'Disable' : 'Enable'}</button>`
            : '';

        const editBtn = perms.canEdit
            ? `<button type="button" onclick="openContactLocationModal('${escapeHtml(item.encrypted_id)}')" class="btn btn-sm btn-primary">Edit</button>`
            : '';

        const deleteBtn = perms.canDelete
            ? `<button type="button" onclick="deleteContactLocation('${escapeHtml(item.encrypted_id)}')" class="btn btn-sm btn-danger">Delete</button>`
            : '';

        html += `
            <tr class="hover:bg-gray-50">
                <td class="px-3 py-2 whitespace-nowrap border border-gray-200">${start + idx + 1}</td>
                <td class="px-3 py-2 text-gray-800 border border-gray-200 font-medium">${escapeHtml(item.brand_name)}</td>
                <td class="px-3 py-2 text-gray-800 border border-gray-200">${escapeHtml(item.title)}</td>
                <td class="px-3 py-2 text-gray-700 border border-gray-200">${escapeHtml(item.location)}</td>
                <td class="px-3 py-2 whitespace-nowrap text-gray-700 border border-gray-200">${escapeHtml(item.contact_number)}</td>
                <td class="px-3 py-2 text-gray-700 border border-gray-200 max-w-xs break-words">${escapeHtml(item.address)}</td>
                <td class="px-3 py-2 text-gray-600 border border-gray-200 text-xs break-all">${item.address_id ? escapeHtml(item.address_id) : '<span class="text-gray-400">—</span>'}</td>
                <td class="px-3 py-2 text-center whitespace-nowrap border border-gray-200">${statusBadge}</td>
                <td class="px-3 py-2 text-center whitespace-nowrap border border-gray-200">
                    <div class="d-inline-flex gap-1">
                        ${toggleBtn}
                        ${editBtn}
                        ${deleteBtn}
                    </div>
                </td>
            </tr>
        `;
    });

    html += `</tbody></table></div>`;

    const totalPages = Math.ceil(contactLocationData.length / contactLocationPerPage);
    html += `
        <div class="flex justify-between items-center mt-4">
            <div>
                <label class="mr-2">Rows per page:</label>
                <select onchange="changeContactLocationRows(this.value)" class="px-2 py-1 border rounded">
                    <option value="10" ${contactLocationPerPage === 10 ? 'selected' : ''}>10</option>
                    <option value="20" ${contactLocationPerPage === 20 ? 'selected' : ''}>20</option>
                    <option value="50" ${contactLocationPerPage === 50 ? 'selected' : ''}>50</option>
                    <option value="100" ${contactLocationPerPage === 100 ? 'selected' : ''}>100</option>
                </select>
            </div>
            <div>
                <button type="button" onclick="prevContactLocationPage()" ${contactLocationPage === 1 ? 'disabled' : ''} class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50">Prev</button>
                <span class="mx-2">Page ${contactLocationPage} of ${totalPages}</span>
                <button type="button" onclick="nextContactLocationPage(${totalPages})" ${contactLocationPage === totalPages ? 'disabled' : ''} class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50">Next</button>
            </div>
        </div>
    `;

    $('#contactLocationsTable').html(html);
}

function changeContactLocationRows(value) {
    contactLocationPerPage = parseInt(value, 10) || 10;
    contactLocationPage = 1;
    renderContactLocationsTable();
}

function prevContactLocationPage() {
    if (contactLocationPage > 1) {
        contactLocationPage--;
        renderContactLocationsTable();
    }
}

function nextContactLocationPage(totalPages) {
    if (contactLocationPage < totalPages) {
        contactLocationPage++;
        renderContactLocationsTable();
    }
}

function toggleContactLocationStatus(encryptedId) {
    $.ajax({
        url: App.getSiteurl() + 'admin/contact-locations/status/' + encodeURIComponent(encryptedId),
        method: 'POST',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                loadContactLocations();
            } else {
                toastr.error(response.message || 'Unable to update status.');
            }
        },
        error: function () {
            toastr.error('An error occurred while updating status.');
        }
    });
}

function deleteContactLocation(encryptedId) {
    Swal.fire({
        title: 'Delete this entry?',
        text: 'This contact location will be permanently removed.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        $.ajax({
            url: App.getSiteurl() + 'admin/contact-locations/delete/' + encodeURIComponent(encryptedId),
            type: 'DELETE',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    Swal.fire({ title: 'Deleted!', text: response.message, icon: 'success' });
                    loadContactLocations();
                } else {
                    Swal.fire({ title: 'Error', text: response.message || 'Unable to delete entry.', icon: 'error' });
                }
            },
            error: function () {
                Swal.fire({ title: 'Error', text: 'An error occurred while deleting.', icon: 'error' });
            }
        });
    });
}

$(document).ready(function () {
    loadContactLocations();

    $('#searchContactLocationInput').on('input', function () {
        contactLocationPage = 1;
        loadContactLocations();
    });

    $('#filterContactLocationStatus').on('change', function () {
        contactLocationPage = 1;
        loadContactLocations();
    });

    $('#contactLocationForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        $('#contactLocationForm .is-invalid').removeClass('is-invalid');
        $('#contactLocationForm .invalid-feedback').empty();

        $('#contactLocationSubmitBtn').prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...'
        );

        $.ajax({
            url: App.getSiteurl() + 'admin/contact-locations/save',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    resetContactLocationForm();
                    toggleModal('contactLocationModal', false);
                    loadContactLocations();
                } else if (response.errors) {
                    $.each(response.errors, function (field, message) {
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + '_error').text(message);
                    });
                } else {
                    toastr.error(response.message || 'Failed to save contact location.');
                }
            },
            error: function () {
                toastr.error('An error occurred while saving.');
            },
            complete: function () {
                $('#contactLocationSubmitBtn').prop('disabled', false).text('Save');
            }
        });
    });
});
