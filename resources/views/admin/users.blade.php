@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')
@section('header-title', 'Gestión de Usuarios')

@section('header-actions')
@endsection
@section('content')
    <!-- Filters -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Buscar por nombre o correo..."
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm transition">
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <select id="roleFilter"
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500 transition">
                <option value="">Todos los roles</option>
                <option value="cliente">Cliente</option>
                <option value="chambeador">Chambeador</option>
            </select>
            <select id="statusFilter"
                class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 outline-none focus:border-blue-500 transition">
                <option value="">Todos los estados</option>
                <option value="activo">Activo</option>
                <option value="bloqueado">Bloqueado</option>
            </select>
        </div>
    </div>

<!-- Users Table Container -->
    <div id="usersTableContainer" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative">
        <!-- Overlay de carga -->
        <div id="loadingOverlay" class="absolute inset-0 bg-white/60 backdrop-blur-sm z-10 hidden flex items-center justify-center">
            <i data-lucide="loader-2" class="w-8 h-8 text-blue-600 animate-spin"></i>
        </div>
        
        @include('admin.partials.users_table')
    </div>

    <!-- Modal de Bloqueo de Usuario -->
    <div id="blockUserModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden transform transition-all p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="shield-alert" class="w-6 h-6 text-red-500"></i>
                    Bloquear a <span id="blockUserName" class="text-gray-600"></span>
                </h3>
                <button id="closeBlockModal" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form id="blockUserForm" class="space-y-4">
                <input type="hidden" id="blockUserId" name="userId">
                
                <div>
                    <label for="blockCategory" class="block text-sm font-medium text-gray-700 mb-1">Motivo Principal</label>
                    <select id="blockCategory" name="category" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500">
                        <option value="">Selecciona un motivo...</option>
                        <optgroup label="Infracciones (Términos Chambeador Cláusula 6)" class="role-chambeador">
                            <option value="Cláusula 6.1: Fraude, robo o suplantación">Cláusula 6.1: Fraude, robo o suplantación</option>
                            <option value="Cláusula 6.2: Acoso o violencia de género (hacia cliente)">Cláusula 6.2: Acoso o violencia de género (hacia cliente)</option>
                            <option value="Cláusula 6.3: Actividades ilícitas o daño a la propiedad">Cláusula 6.3: Actividades ilícitas o daño a la propiedad</option>
                            <option value="Cláusula 6.4: Evasión del sistema o cobros abusivos">Cláusula 6.4: Evasión del sistema o cobros abusivos</option>
                        </optgroup>
                        <optgroup label="Infracciones (Términos Cliente Cláusula 6)" class="role-cliente hidden" style="display: none;">
                            <option value="Cláusula 6.1: Fraude, extorsión o suplantación">Cláusula 6.1: Fraude, extorsión o suplantación</option>
                            <option value="Cláusula 6.2: Acoso o violencia de género (hacia chambeador)">Cláusula 6.2: Acoso o violencia de género (hacia chambeador)</option>
                            <option value="Cláusula 6.3: Uso de la cuenta para actividades ilícitas">Cláusula 6.3: Uso de la cuenta para actividades ilícitas</option>
                            <option value="Cláusula 6.4: Evasión del sistema o acuerdos externos">Cláusula 6.4: Evasión del sistema o acuerdos externos</option>
                        </optgroup>
                        <optgroup label="Otros Motivos">
                            <option value="Servicios de Mala Calidad">Servicios de Mala Calidad</option>
                            <option value="Spam">Spam</option>
                            <option value="Otro">Otro</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label for="blockReason" class="block text-sm font-medium text-gray-700 mb-1">Detalles o Pruebas (Opcional)</label>
                    <textarea id="blockReason" name="reason" rows="3" placeholder="Ingresa más detalles para el registro..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Este motivo será enviado por correo al usuario y guardado en su historial.</p>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="cancelBlockModal" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition">Cancelar</button>
                    <button type="submit" id="confirmBlockBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex justify-center items-center gap-2">
                        <i data-lucide="ban" class="w-4 h-4"></i> Bloquear Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Advertencia de Usuario -->
    <div id="warningUserModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden transform transition-all p-6 border-t-4 border-yellow-400">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-yellow-500"></i>
                    Advertir a <span id="warningUserName" class="text-gray-600"></span>
                </h3>
                <button id="closeWarningModal" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Strike Counter Badge -->
            <div id="strikesBadge" class="flex items-center gap-2 bg-yellow-50 border border-yellow-200 rounded-lg px-4 py-2 mb-4">
                <i data-lucide="zap" class="w-4 h-4 text-yellow-600 flex-shrink-0"></i>
                <p class="text-sm text-yellow-800">Este usuario tiene actualmente <strong id="strikesDisplay">?</strong>/3 strikes. <span id="strikesWarningNote" class="font-semibold text-red-600 hidden">Al agregar esta advertencia, será bloqueado automáticamente.</span></p>
            </div>

            <form id="warningUserForm" class="space-y-4">
                <input type="hidden" id="warningUserId" name="userId">

                <div>
                    <label for="warningCategory" class="block text-sm font-medium text-gray-700 mb-1">Categoría de la Infracción</label>
                    <select id="warningCategory" name="category" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                        <option value="">Selecciona una categoría...</option>
                        <optgroup label="Infracciones (Términos Chambeador Cláusula 6)" class="role-chambeador">
                            <option value="Cláusula 6.1: Fraude, robo o suplantación">Cláusula 6.1: Fraude, robo o suplantación</option>
                            <option value="Cláusula 6.2: Acoso o violencia de género (hacia cliente)">Cláusula 6.2: Acoso o violencia de género (hacia cliente)</option>
                            <option value="Cláusula 6.3: Actividades ilícitas o daño a la propiedad">Cláusula 6.3: Actividades ilícitas o daño a la propiedad</option>
                            <option value="Cláusula 6.4: Evasión del sistema o cobros abusivos">Cláusula 6.4: Evasión del sistema o cobros abusivos</option>
                        </optgroup>
                        <optgroup label="Infracciones (Términos Cliente Cláusula 6)" class="role-cliente hidden" style="display: none;">
                            <option value="Cláusula 6.1: Fraude, extorsión o suplantación">Cláusula 6.1: Fraude, extorsión o suplantación</option>
                            <option value="Cláusula 6.2: Acoso o violencia de género (hacia chambeador)">Cláusula 6.2: Acoso o violencia de género (hacia chambeador)</option>
                            <option value="Cláusula 6.3: Uso de la cuenta para actividades ilícitas">Cláusula 6.3: Uso de la cuenta para actividades ilícitas</option>
                            <option value="Cláusula 6.4: Evasión del sistema o acuerdos externos">Cláusula 6.4: Evasión del sistema o acuerdos externos</option>
                        </optgroup>
                        <optgroup label="Otros Motivos">
                            <option value="Servicios de Mala Calidad">Servicios de Mala Calidad</option>
                            <option value="Lenguaje Ofensivo">Lenguaje Ofensivo o Acoso Leve</option>
                            <option value="Spam">Spam</option>
                            <option value="Otro">Otro</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label for="warningReason" class="block text-sm font-medium text-gray-700 mb-1">Detalles de la Infracción</label>
                    <textarea id="warningReason" name="reason" rows="3" required placeholder="Describe brevemente por qué se envía esta advertencia..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-yellow-500 focus:border-yellow-500"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Este mensaje será enviado por correo al usuario con el conteo de strikes.</p>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="cancelWarningModal" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition">Cancelar</button>
                    <button type="submit" id="confirmWarningBtn" class="px-4 py-2 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition flex justify-center items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i> Enviar Advertencia
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    const tableContainer = document.getElementById('usersTableContainer');
    const loadingOverlay = document.getElementById('loadingOverlay');

    let debounceTimer;

    const fetchUsers = () => {
        loadingOverlay.classList.remove('hidden');
        
        const params = new URLSearchParams({
            search: searchInput.value,
            role: roleFilter.value,
            status: statusFilter.value
        });

        fetch(`{{ route('admin.users') }}?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            // Reemplazar la tabla pero mantener el overlay
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            
            // Buscar la etiqueta table y paginación en el HTML devuelto
            const newTable = tempDiv.querySelector('.overflow-x-auto');
            const newPagination = tempDiv.querySelector('.px-6.py-4.border-t');
            
            const currentTable = tableContainer.querySelector('.overflow-x-auto');
            const currentPagination = tableContainer.querySelector('.px-6.py-4.border-t');
            
            if (newTable && currentTable) currentTable.replaceWith(newTable);
            if (newPagination && currentPagination) currentPagination.replaceWith(newPagination);
            
            lucide.createIcons();
            attachPaginationListeners();
        })
        .finally(() => {
            loadingOverlay.classList.add('hidden');
        });
    };

    // Listeners para filtros
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchUsers, 400);
    });

    roleFilter.addEventListener('change', fetchUsers);
    statusFilter.addEventListener('change', fetchUsers);

    // Listener para paginación AJAX
    function attachPaginationListeners() {
        const links = document.querySelectorAll('#usersTableContainer nav a');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                loadingOverlay.classList.remove('hidden');
                
                fetch(this.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    
                    const newTable = tempDiv.querySelector('.overflow-x-auto');
                    const newPagination = tempDiv.querySelector('.px-6.py-4.border-t');
                    
                    const currentTable = tableContainer.querySelector('.overflow-x-auto');
                    const currentPagination = tableContainer.querySelector('.px-6.py-4.border-t');
                    
                    if (newTable && currentTable) currentTable.replaceWith(newTable);
                    if (newPagination && currentPagination) currentPagination.replaceWith(newPagination);
                    
                    lucide.createIcons();
                    attachPaginationListeners();
                    
                    // Hacer scroll hacia arriba al cambiar de página
                    window.scrollTo({ top: tableContainer.offsetTop - 100, behavior: 'smooth' });
                })
                .finally(() => {
                    loadingOverlay.classList.add('hidden');
                });
            });
        });
    }

    attachPaginationListeners();

    // Lógica del Modal y Toggle Block
    const blockModal = document.getElementById('blockUserModal');
    const closeBlockModal = document.getElementById('closeBlockModal');
    const cancelBlockModal = document.getElementById('cancelBlockModal');
    const blockUserForm = document.getElementById('blockUserForm');
    
    function toggleOptionsByRole(modalId, roleId) {
        const select = modalId === 'block' ? document.getElementById('blockCategory') : document.getElementById('warningCategory');
        const isCliente = parseInt(roleId) === 3;
        
        select.value = "";
        
        select.querySelectorAll('.role-cliente').forEach(el => {
            if (isCliente) {
                el.classList.remove('hidden');
                el.style.display = '';
            } else {
                el.classList.add('hidden');
                el.style.display = 'none';
            }
        });
        
        select.querySelectorAll('.role-chambeador').forEach(el => {
            if (!isCliente) {
                el.classList.remove('hidden');
                el.style.display = '';
            } else {
                el.classList.add('hidden');
                el.style.display = 'none';
            }
        });
    }

    // Función para abrir modal y setear datos
    function openBlockModal(userId, userName, roleId) {
        document.getElementById('blockUserId').value = userId;
        document.getElementById('blockUserName').innerText = userName;
        blockUserForm.reset();
        toggleOptionsByRole('block', roleId);
        blockModal.classList.remove('hidden');
    }

    // Funciones para cerrar modal
    function hideBlockModal() {
        blockModal.classList.add('hidden');
    }
    
    closeBlockModal.addEventListener('click', hideBlockModal);
    cancelBlockModal.addEventListener('click', hideBlockModal);

    // Reemplazamos la función global con Event Delegation sobre el document
    document.addEventListener('click', function(e) {
        // Encontramos si se clickeó el botón de toggle o uno de sus hijos
        const targetBtn = e.target.closest('button[data-action="toggle-block"]');
        if (!targetBtn) return;

        e.preventDefault();

        const userId = targetBtn.dataset.id;
        const isBlocked = targetBtn.dataset.blocked === 'true';
        const userName = targetBtn.dataset.name || 'Usuario';
        const roleId = targetBtn.dataset.role || 2;

        if (!isBlocked) {
            // Si el usuario está activo y se va a bloquear, abrimos el modal
            openBlockModal(userId, userName, roleId);
        } else {
            // Si el usuario está bloqueado y se va a desbloquear, confirmar y procesar directo
            if (!confirm('¿Estás seguro de desbloquear a ' + userName + '?')) return;
            processToggleBlock(userId, false, '', '', targetBtn);
        }
    });

    // Procesar el envío del formulario del modal (Bloqueo)
    blockUserForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const userId = document.getElementById('blockUserId').value;
        const category = document.getElementById('blockCategory').value;
        const reason = document.getElementById('blockReason').value;

        if (!category) {
            alert('Debes seleccionar una categoría.');
            return;
        }

        const confirmBtn = document.getElementById('confirmBlockBtn');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Procesando...';
        confirmBtn.disabled = true;

        // Buscamos el botón en la tabla (opcional, para UI state)
        const tableBtn = document.querySelector(`button[data-action="toggle-block"][data-id="${userId}"]`);

        processToggleBlock(userId, true, reason, category, tableBtn, function() {
            hideBlockModal();
            confirmBtn.innerHTML = originalText;
            confirmBtn.disabled = false;
        });
    });

    // Función unificada para hacer el fetch
    function processToggleBlock(userId, willBlock, motivoText, categoryVal, buttonElement, onComplete) {
        let originalIcon = null;
        if (buttonElement) {
            originalIcon = buttonElement.innerHTML;
            buttonElement.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>';
            buttonElement.disabled = true;
            lucide.createIcons();
        }

        fetch(`{{ url('/admin/users') }}/${userId}/toggle-block`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ motivo: motivoText, categoria: categoryVal })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                fetchUsers();
                // alert(data.message); // Opcional
            } else {
                alert(data.message || 'Ocurrió un error al actualizar el usuario.');
                if (buttonElement && originalIcon) buttonElement.innerHTML = originalIcon;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión al servidor.');
            if (buttonElement && originalIcon) buttonElement.innerHTML = originalIcon;
        })
        .finally(() => {
            if (buttonElement) buttonElement.disabled = false;
            if (typeof onComplete === 'function') onComplete();
        });
    }
    
    // ===== MODAL DE ADVERTENCIA (STRIKES) =====
    const warningModal = document.getElementById('warningUserModal');
    const closeWarningModal = document.getElementById('closeWarningModal');
    const cancelWarningModal = document.getElementById('cancelWarningModal');
    const warningUserForm = document.getElementById('warningUserForm');

    function openWarningModal(userId, userName, currentStrikes, roleId) {
        document.getElementById('warningUserId').value = userId;
        document.getElementById('warningUserName').innerText = userName;
        document.getElementById('strikesDisplay').innerText = currentStrikes;
        warningUserForm.reset();
        toggleOptionsByRole('warning', roleId);
        // Mostrar advertencia de bloqueo automático si ya tiene 2 strikes
        const warningNote = document.getElementById('strikesWarningNote');
        if (parseInt(currentStrikes) >= 2) {
            warningNote.classList.remove('hidden');
        } else {
            warningNote.classList.add('hidden');
        }
        warningModal.classList.remove('hidden');
    }

    function hideWarningModal() {
        warningModal.classList.add('hidden');
    }

    closeWarningModal.addEventListener('click', hideWarningModal);
    cancelWarningModal.addEventListener('click', hideWarningModal);

    // Detectar clic en botón de advertencia (Delta Delegation)
    document.addEventListener('click', function(e) {
        const targetBtn = e.target.closest('button[data-action="send-warning"]');
        if (!targetBtn) return;
        e.preventDefault();
        openWarningModal(targetBtn.dataset.id, targetBtn.dataset.name || 'Usuario', targetBtn.dataset.strikes || 0, targetBtn.dataset.role || 2);
    });

    // Procesar el envío del formulario de advertencia
    warningUserForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const userId = document.getElementById('warningUserId').value;
        const category = document.getElementById('warningCategory').value;
        const reason = document.getElementById('warningReason').value;

        if (!category || !reason.trim()) {
            alert('Por favor completa la categoría y el detalle.');
            return;
        }

        const confirmBtn = document.getElementById('confirmWarningBtn');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Enviando...';
        confirmBtn.disabled = true;

        fetch(`{{ url('/admin/users') }}/${userId}/send-warning`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ categoria: category, motivo: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                hideWarningModal();
                fetchUsers(); // Actualizar la tabla
                if (data.auto_blocked) {
                    alert('⛔ ' + data.message); // Aviso de bloqueo automático
                } else {
                    alert('⚠️ ' + data.message);
                }
            } else {
                alert(data.message || 'Ocurrió un error al enviar la advertencia.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión al servidor.');
        })
        .finally(() => {
            confirmBtn.innerHTML = originalText;
            confirmBtn.disabled = false;
        });
    });
});
</script>
@endpush