<!-- Contact Location Modal -->
<div id="contactLocationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[95vh] overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900 head">Add Contact Location</h2>
            <button type="button" data-close="contactLocationModal" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                ✕
            </button>
        </div>

        <div class="p-6">
            <form id="contactLocationForm" class="space-y-5">
                <?= csrf_field() ?>
                <input type="hidden" name="itmId" id="contact_edit_id" value="" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="brand_name" class="block text-sm font-medium text-gray-700 mb-1">Brand Name *</label>
                        <input type="text" id="brand_name" name="brand_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g. Levora" required>
                        <div class="invalid-feedback" id="brand_name_error"></div>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                        <input type="text" id="title" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g. Thodupuzha Showroom" required>
                        <div class="invalid-feedback" id="title_error"></div>
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location *</label>
                        <input type="text" id="location" name="location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g. Thodupuzha, Kerala" required>
                        <div class="invalid-feedback" id="location_error"></div>
                    </div>

                    <div>
                        <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-1">Contact Number *</label>
                        <input type="text" id="contact_number" name="contact_number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g. +91 8113905557" required>
                        <div class="invalid-feedback" id="contact_number_error"></div>
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                    <textarea id="address" name="address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter full street address" required></textarea>
                    <div class="invalid-feedback" id="address_error"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="address_id" class="block text-sm font-medium text-gray-700 mb-1">Address ID (Google Maps Place ID)</label>
                        <input type="text" id="address_id" name="address_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Optional, e.g. ChIJd8BlQ2BZwokRAFUEcm_qrcA">
                        <div class="invalid-feedback" id="address_id_error"></div>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <div class="invalid-feedback" id="status_error"></div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" data-close="contactLocationModal" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors !rounded-md">Cancel</button>
                    <button type="submit" id="contactLocationSubmitBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors !rounded-md">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
