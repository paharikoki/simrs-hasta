<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h3 class="card-title mb-0" style="font-weight: 500; font-size: 1rem; color: #212529;">Menu Structure</h3>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Menu actions">
                        <button type="button" class="btn btn-outline-primary" id="btnAddRoot" data-toggle="modal" data-target="#modalMenu">
                            <i class="fa fa-plus mr-1"></i> Add Root
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnExpandAll" aria-label="Expand all">
                            <i class="fa fa-expand-alt"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnCollapseAll" aria-label="Collapse all">
                            <i class="fa fa-compress-alt"></i>
                        </button>
                    </div>
                </div>
                        <div class="alert alert-info d-none" id="saveStatus">
                            <i class="fa fa-info-circle"></i> Changes saved automatically when you drop items.
                        </div>
                        <div class="dd" id="menuTree">
                            <ol class="dd-list" id="menuList">
                                <!-- Menu items will be rendered here via JS -->
                            </ol>
                        </div>
                        <div class="text-center py-5 d-none" id="emptyState">
                            <i class="fa fa-bars fa-2x text-muted mb-3" style="opacity: 0.5;"></i>
                            <h5 class="text-muted mb-2" style="font-weight: 500;">No menus yet</h5>
                            <p class="text-muted small mb-3">Click "Add Root" to create your first menu item</p>
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalMenu">
                                <i class="fa fa-plus mr-1"></i> Create Menu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal for Add/Edit Menu -->
<div class="modal fade" id="modalMenu" tabindex="-1" role="dialog" aria-labelledby="modalMenuLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formMenu" action="<?= base_url('manage/menu_save') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalMenuLabel"><i class="fa fa-bars"></i> <span id="modalTitle">Add Menu</span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="txtID" id="txtID" value="">
                    <input type="hidden" name="txtParentID" id="txtParentID" value="0">
                    
                    <div class="form-group">
                        <label for="txtName">Menu Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="txtName" name="txtname" required placeholder="Enter menu name">
                    </div>
                    
                    <div class="form-group">
                        <label for="txtSeq">Sequence/Order <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="txtSeq" name="txtseq" value="0" min="0" required>
                        <small class="form-text text-muted">Lower numbers appear first</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="txtLink">Link/URL</label>
                        <input type="text" class="form-control" id="txtLink" name="txtlink" placeholder="/controller/method or full URL">
                        <small class="form-text text-muted">Leave empty for parent menu (dropdown). Use relative paths like <code>master/user</code> or full URLs.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="txtTarget">Target</label>
                        <select class="form-control" id="txtTarget" name="txttarget">
                            <option value="_self">_self (Same window)</option>
                            <option value="_blank">_blank (New tab)</option>
                            <option value="_parent">_parent</option>
                            <option value="_top">_top</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="txtIcon">Icon (FontAwesome)</label>
                        <input type="text" class="form-control" id="txtIcon" name="txticon" value="fa-folder" placeholder="fa-folder, fa-user, fa-cog, etc.">
                        <small class="form-text text-muted">FontAwesome 5 class name. <a href="https://fontawesome.com/v5/search" target="_blank">Browse icons</a></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="txtKodeRM">Kode RM (Optional)</label>
                        <input type="text" class="form-control" id="txtKodeRM" name="txtkode_rm" placeholder="RM code for medical records">
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="chkMainMenu" name="selmainmenu[]" value="1">
                            <label class="custom-control-label" for="chkMainMenu">Show in Main Navigation</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="save" class="btn btn-primary" id="btnSaveMenu">
                        <i class="fa fa-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-labelledby="modalDeleteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalDeleteLabel"><i class="fa fa-exclamation-triangle"></i> Confirm Delete</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteMenuName"></strong> and all its children?</p>
                <p class="text-danger"><i class="fa fa-warning"></i> This action cannot be undone!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete">
                    <i class="fa fa-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $this->include('manage/menu_js') ?>
<?= $this->endSection() ?>
