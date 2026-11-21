<?php
/**
 * JavaScript for Menu Management - Drag & Drop Multi-level Menu
 */
?>
<!-- SortableJS for drag and drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
// Global variables
let menuData = [];
let sortableInstances = [];
let deleteTargetId = null;
let deleteTargetName = '';

// Initialize on document ready
$(document).ready(function() {
    loadMenuTree();
    initEventHandlers();
});

// Load menu tree from server
function loadMenuTree() {
    $.get('<?= base_url("manage/menu_json") ?>', function(response) {
        if (response.success) {
            menuData = response.data;
            renderMenuTree(menuData);
            initSortable();
        } else {
            showAlert('Error loading menu: ' + response.message, 'danger');
        }
    }).fail(function() {
        showAlert('Failed to load menu data', 'danger');
    });
}

// Render menu tree as nested HTML
function renderMenuTree(items, parentId = 0, depth = 0) {
    const $container = parentId === 0 ? $('#menuList') : $(`#menuList [data-id="${parentId}"] > .dd-list`);
    let html = '';
    
    items.filter(item => item.PARENTID == parentId).forEach((item, index) => {
        const hasChildren = items.some(child => child.PARENTID == item.MENUID);
        const iconClass = item.ICON || 'fa-folder';
        const isMainMenu = item.ISMAINMENU == 1;
        const statusBadge = item.STATUSID == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>';
        
        html += `
            <li class="dd-item" data-id="${item.MENUID}" data-parent="${item.PARENTID}" data-depth="${depth}">
                <div class="dd-handle dd3-handle">
                    <i class="fa fa-bars"></i>
                </div>
                <div class="dd3-content d-flex align-items-center">
                    <div class="menu-item-info flex-grow-1">
                        <div class="d-flex align-items-center">
                            <i class="fa ${iconClass} mr-2 text-primary"></i>
                            <strong>${escapeHtml(item.NAME)}</strong>
                            ${statusBadge}
                            ${isMainMenu ? '<span class="badge badge-info ml-1">Main Menu</span>' : ''}
                            ${item.LINKPAGE ? `<span class="badge badge-secondary ml-1">${escapeHtml(item.LINKPAGE)}</span>` : ''}
                        </div>
                        <small class="text-muted d-block mt-1">
                            ID: ${item.MENUID} | Seq: ${item.SEQ} | Parent: ${item.PARENTID || 'Root'}
                        </small>
                    </div>
                    <div class="menu-item-actions ml-3">
                        <button type="button" class="btn btn-sm btn-outline-primary btnAddChild" title="Add Child" data-parent="${item.MENUID}">
                            <i class="fa fa-plus"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary btnEdit" title="Edit" data-id="${item.MENUID}">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btnDelete" title="Delete" data-id="${item.MENUID}" data-name="${escapeHtml(item.NAME)}">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
                ${hasChildren ? '<ol class="dd-list"></ol>' : ''}
            </li>
        `;
    });
    if (parentId === 0) {
        $('#menuList').html(html);
    } else {
        $container.html(html);
    }
    
    // Recursively render children for each item that has them
    items.filter(item => item.PARENTID == parentId).forEach(item => {
        if (items.some(child => child.PARENTID == item.MENUID)) {
            renderMenuTree(items, item.MENUID, depth + 1);
        }
    });
    
    // Toggle empty state
    if (menuData.length === 0) {
        $('#emptyState').removeClass('d-none');
        $('#menuTree').addClass('d-none');
    } else {
        $('#emptyState').addClass('d-none');
        $('#menuTree').removeClass('d-none');
    }
}

// Initialize SortableJS on all dd-lists
function initSortable() {
    // Destroy existing instances
    sortableInstances.forEach(instance => instance.destroy());
    sortableInstances = [];
    
    const lists = document.querySelectorAll('.dd-list');
    lists.forEach(list => {
        const sortable = new Sortable(list, {
            group: 'menuTree',
            animation: 150,
            handle: '.dd-handle',
            delay: 100,
            delayOnTouchOnly: true,
            forceFallback: true,
            fallbackClass: 'sortable-fallback',
            fallbackOnBody: true,
            swapThreshold: 0.65,
            
            onStart: function(evt) {
                $(evt.item).addClass('dragging');
            },
            
            onEnd: function(evt) {
                $(evt.item).removeClass('dragging');
                if (evt.oldIndex !== evt.newIndex || evt.from !== evt.to) {
                    saveMenuOrder();
                }
            },
            
            onAdd: function(evt) {
                saveMenuOrder();
            },
            
            onUpdate: function(evt) {
                saveMenuOrder();
            }
        });
        sortableInstances.push(sortable);
    });
}

// Save menu order after drag-drop
function saveMenuOrder() {
    const items = [];
    $('#menuList .dd-item').each(function(index) {
        const $item = $(this);
        const id = $item.data('id');
        const parentId = $item.closest('.dd-list').parent('.dd-item').data('id') || 0;
        const depth = getDepth($item);
        
        items.push({
            id: id,
            parent_id: parentId,
            seq: index + 1,
            depth: depth
        });
    });
    // Send to server
    $.ajax({
        url: '<?= base_url("manage/menu_reorder") ?>',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ items: items }),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast('Menu order saved', 'success');
                loadMenuTree(); // Reload to get updated structure
            } else {
                showAlert('Error saving order: ' + response.message, 'danger');
                loadMenuTree(); // Revert on error
            }
        },
        error: function() {
            showAlert('Failed to save menu order', 'danger');
            loadMenuTree(); // Revert on error
        }
    });
}

// Get depth of an item in the tree
function getDepth($item) {
    let depth = 0;
    let parent = $item.parent('.dd-list').parent('.dd-item');
    while (parent.length) {
        depth++;
        parent = parent.parent('.dd-list').parent('.dd-item');
    }
    return depth;
}

// Event handlers
function initEventHandlers() {
    // Add root menu
    $('#btnAddRoot').click(function() {
        resetModal();
        $('#modalTitle').text('Add Root Menu');
        $('#txtParentID').val(0);
        $('#modalMenu').modal('show');
    });
    
    // Add child menu (delegated)
    $(document).on('click', '.btnAddChild', function() {
        const parentId = $(this).data('parent');
        resetModal();
        $('#modalTitle').text('Add Child Menu');
        $('#txtParentID').val(parentId);
        $('#modalMenu').modal('show');
    });
    
    // Edit menu (delegated)
    $(document).on('click', '.btnEdit', function() {
        const id = $(this).data('id');
        loadMenuForEdit(id);
    });
    
    // Delete menu (delegated)
    $(document).on('click', '.btnDelete', function() {
        deleteTargetId = $(this).data('id');
        deleteTargetName = $(this).data('name');
        $('#deleteMenuName').text(deleteTargetName);
        $('#modalDelete').modal('show');
    });
    
    // Confirm delete
    $('#btnConfirmDelete').click(function() {
        if (deleteTargetId) {
            $.post('<?= base_url("manage/menu_del") ?>', { kode: deleteTargetId }, function(response) {
                if (response.success) {
                    showToast('Menu deleted', 'success');
                    loadMenuTree();
                } else {
                    showAlert('Error deleting menu: ' + response.message, 'danger');
                }
                $('#modalDelete').modal('hide');
                deleteTargetId = null;
            }).fail(function() {
                showAlert('Failed to delete menu', 'danger');
                $('#modalDelete').modal('hide');
            });
        }
    });
    
    // Form submit
    $('#formMenu').submit(function(e) {
        e.preventDefault();
        saveMenu();
    });
    
    // Save menu (create or update)
    function saveMenu() {
        const formData = $('#formMenu').serialize();
        const url = $('#txtID').val() ? '<?= base_url("manage/menu_save") ?>' : '<?= base_url("manage/menu_save") ?>';
        
        $.post(url, formData, function(response) {
            if (response.success) {
                showToast('Menu saved', 'success');
                $('#modalMenu').modal('hide');
                loadMenuTree();
            } else {
                showAlert('Error saving menu: ' + response.message, 'danger');
            }
        }).fail(function() {
            showAlert('Failed to save menu', 'danger');
        });
    }
    
    // Expand/Collapse all
    $('#btnExpandAll').click(function() {
        $('.dd-list').show();
        $('.dd-item').removeClass('collapsed');
    });
    
    $('#btnCollapseAll').click(function() {
        $('.dd-list').not('#menuList').hide();
        $('.dd-item').addClass('collapsed');
    });
    
    // Per-item toggle (delegated)
    $(document).on('click', '.btnToggle', function(e) {
        e.stopPropagation();
        const $btn = $(this);
        const menuId = $btn.data('id');
        const $item = $("#menuList .dd-item[data-id='" + menuId + "'"]);
        const wasCollapsed = $item.hasClass('collapsed');
        $item.toggleClass('collapsed');
        $btn.attr('aria-expanded', !wasCollapsed);
    });
    // Reset modal on close
    $('#modalMenu').on('hidden.bs.modal', function() {
        resetModal();
    });
}

// Load menu data for editing
function loadMenuForEdit(id) {
    $.get('<?= base_url("manage/menu_get") ?>/' + id, function(response) {
        if (response.success && response.data) {
            const item = response.data;
            resetModal();
            $('#modalTitle').text('Edit Menu');
            $('#txtID').val(item.MENUID);
            $('#txtParentID').val(item.PARENTID);
            $('#txtName').val(item.NAME);
            $('#txtSeq').val(item.SEQ);
            $('#txtLink').val(item.LINKPAGE || '');
            $('#txtTarget').val(item.TARGET || '_self');
            $('#txtIcon').val(item.ICON || 'fa-folder');
            $('#txtKodeRM').val(item.KODE_RM || '');
            $('#chkMainMenu').prop('checked', item.ISMAINMENU == 1);
            $('#modalMenu').modal('show');
        } else {
            showAlert('Error loading menu data', 'danger');
        }
    }).fail(function() {
        showAlert('Failed to load menu data', 'danger');
    });
}

// Reset modal form
function resetModal() {
    $('#formMenu')[0].reset();
    $('#txtID').val('');
    $('#txtParentID').val(0);
    $('#txtSeq').val(0);
    $('#txtTarget').val('_self');
    $('#txtIcon').val('fa-folder');
    $('#chkMainMenu').prop('checked', false);
    $('#modalTitle').text('Add Menu');
}

// Utility: escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Show toast notification
function showToast(message, type = 'info') {
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'danger' ? 'danger' : 'info'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="close btn-close-white ml-2 mb-1" data-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    let $toastContainer = $('.toast-container');
    if (!$toastContainer.length) {
        $toastContainer = $('<div class="toast-container position-fixed bottom-0 right-0 p-3" style="z-index: 9999;"></div>');
        $('body').append($toastContainer);
    }
    const $toast = $(toastHtml);
    $toastContainer.append($toast);
    $toast.toast({ delay: 3000 }).toast('show');
    $toast.on('hidden.bs.toast', function() { $(this).remove(); });
}

// Show alert in card
function showAlert(message, type) {
    const $alert = $(`
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `);
    $('.card-body').prepend($alert);
    setTimeout(() => $alert.alert('close'), 5000);
}
</script>

<style>
/* Menu Tree Styles */
.dd {
    position: relative;
}

.dd-list {
    display: block;
    position: relative;
    margin: 0;
    padding: 0;
    list-style: none;
}

.dd-list .dd-list {
    padding-left: 30px;
}

.dd-item {
    display: block;
    position: relative;
    margin: 5px 0;
    padding: 0;
}

.dd-handle {
    display: block;
    margin: 0;
    padding: 8px 12px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 3px;
    cursor: move;
    touch-action: none;
}

.dd-handle:hover {
    background: #e9ecef;
}

.dd3-handle {
    float: left;
    width: 36px;
    height: 100%;
    margin: 0;
    text-align: center;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 3px 0 0 3px;
    cursor: grab;
}

.dd3-handle:hover {
    background: #5a6268;
}

.dd3-handle:active {
    cursor: grabbing;
}

.dd3-content {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    background: #fff;
    border: 1px solid #dee2e6;
    border-left: none;
    border-radius: 0 3px 3px 0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.dd-item.dragging .dd3-content {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    background: #f8f9fa;
}

.sortable-fallback {
    background: #fff;
    border: 2px dashed #007bff;
    box-shadow: 0 4px 12px rgba(0,123,255,0.2);
}

.menu-item-actions .btn {
    padding: 4px 8px;
    margin-left: 4px;
}

.menu-item-actions .btn i {
    font-size: 12px;
}

.dd-item.collapsed > .dd-list {
    display: none;
}

.dd-item.collapsed > .dd3-content .fa-angle-down::before {
    content: "\f105"; /* fa-chevron-right */
}

@media (max-width: 768px) {
    .dd-list .dd-list {
        padding-left: 20px;
    }
    
    .menu-item-info small {
        display: none;
    }
}
</style>