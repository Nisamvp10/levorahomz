<?= $this->extend('template/layout/main') ?>
<?= $this->section('content') ?>
    <!-- Titlebar -->
    <div class="flex items-center justify-between">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-0">
                <h1 class="h3 mb-0"><?= esc($page ?? 'Contact Locations') ?></h1>
                <?php if (hasPermission('', 'create_contact_locations')) : ?>
                <div>
                    <button type="button" onclick="openContactLocationModal()" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Add Contact Location
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Body -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden p-4">
        <div class="flex flex-col md:flex-row gap-4 mb-6">
            <!-- Search Input -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search text-gray-400">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </div>
                <input type="text" id="searchContactLocationInput" placeholder="Search by brand, title, location, phone, or address..." class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>

            <!-- Status Filter -->
            <div class="w-full md:w-48">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-filter text-gray-400">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                        </svg>
                    </div>
                    <select id="filterContactLocationStatus" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none">
                        <option value="all" selected>All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <div id="contactLocationsTable"></div>
        </div>
    </div>

    <?= view('modal/contactLocationModal') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    window.CONTACT_LOCATION_PERMS = {
        canEdit: <?= hasPermission('', 'create_contact_locations') ? 'true' : 'false' ?>,
        canDelete: <?= hasPermission('', 'delete_contact_locations') ? 'true' : 'false' ?>
    };
</script>
<script src="<?= base_url('public/assets/js/contact_locations.js') ?>"></script>
<?= $this->endSection() ?>
