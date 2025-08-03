<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Database Management';
$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', ['position' => \yii\web\View::POS_HEAD]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/sweetalert2@11', ['position' => \yii\web\View::POS_HEAD]);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0"><?= Html::encode($this->title) ?></h1>
</div>

<!-- Database Selection Card -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-database mr-2"></i>Database Selection</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <label for="databaseSelect" class="form-label">Select Database</label>
                <select class="form-control" id="databaseSelect">
                    <option value="">Choose a database...</option>
                    <?php foreach ($databases as $database): ?>
                        <option value="<?= Html::encode($database) ?>"><?= Html::encode($database) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Available databases: <?= count($databases) ?></small>
                <button type="button" class="btn btn-sm btn-success mt-2" id="selectDatabase" disabled>
                    <i class="fas fa-check"></i> Select Database
                </button>
            </div>
                         <div class="col-md-4">
                 <label for="tableSelect" class="form-label">Select Table</label>
                 <select class="form-control" id="tableSelect" disabled>
                     <option value="">Choose a table...</option>
                 </select>
             </div>
             <div class="col-md-4">
                 <label class="form-label">Actions</label>
                 <div class="btn-group d-block" role="group">
                     <button type="button" class="btn btn-sm btn-success" id="insertBtn" disabled>
                         <i class="fas fa-plus"></i> Insert Data
                     </button>
                     <button type="button" class="btn btn-sm btn-info" id="viewBtn" disabled>
                         <i class="fas fa-eye"></i> View Data
                     </button>
                 </div>
             </div>
            
        </div>
    </div>
</div>

<!-- Data Management Forms -->
<div id="insertForm" class="card mb-4" style="display: none;">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-plus mr-2"></i>Insert Data</h6>
    </div>
    <div class="card-body">
        <form id="insertDataForm">
            <div id="insertFields"></div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Insert Data
            </button>
        </form>
    </div>
</div>

<div id="updateForm" class="card mb-4" style="display: none;">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-edit mr-2"></i>Update Data</h6>
    </div>
    <div class="card-body">
        <form id="updateDataForm">
            <div class="row">
                <div class="col-md-6">
                    <h6>Where Condition</h6>
                    <div id="updateConditionFields"></div>
                </div>
                <div class="col-md-6">
                    <h6>Update Values</h6>
                    <div id="updateValueFields"></div>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update Data
            </button>
        </form>
    </div>
</div>

<div id="deleteForm" class="card mb-4" style="display: none;">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-trash mr-2"></i>Delete Data</h6>
    </div>
    <div class="card-body">
        <form id="deleteDataForm">
            <div id="deleteConditionFields"></div>
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Data
            </button>
        </form>
    </div>
</div>

<!-- Data View Table -->
<div id="dataView" class="card mb-4" style="display: none;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="fas fa-table mr-2"></i>Data View</h6>
        <div>
            <button class="btn btn-sm btn-outline-secondary" id="prevPage" disabled>
                <i class="fas fa-chevron-left"></i> Previous
            </button>
            <span class="mx-2" id="pageInfo">Page 1</span>
            <button class="btn btn-sm btn-outline-secondary" id="nextPage">
                Next <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="dataTable">
                <thead id="tableHeader"></thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.card-header {
    border-bottom: none;
    padding: 1.2rem 1.5rem;
    background: linear-gradient(135deg, var(--primary-color), #2980b9) !important;
    color: white;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.btn-group .btn {
    border-radius: 6px;
    margin-right: 5px;
}

.table th {
    background-color: #f8f9fa;
    border-top: none;
    font-weight: 600;
}

.table td {
    vertical-align: middle;
}

.field-group {
    margin-bottom: 1rem;
    padding: 1rem;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background-color: #f8f9fa;
}

.field-group label {
    font-weight: 600;
    color: #495057;
}

.field-group input[readonly] {
    background-color: #e9ecef;
    color: #6c757d;
    cursor: not-allowed;
}

.field-group select {
    background-color: #fff;
}

.field-group select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.auto-filled-field {
    background-color: #d4edda !important;
    border-color: #c3e6cb !important;
}

.auto-filled-field:focus {
    background-color: #d4edda !important;
    border-color: #c3e6cb !important;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
}

.alert {
    border-radius: 8px;
    border: none;
}

.loading {
    opacity: 0.6;
    pointer-events: none;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-bottom: 0.5rem;
        margin-right: 0;
    }
}
</style>

<script>
// Wait for jQuery to be available
(function($) {
    let currentDatabase = '';
    let currentTable = '';
    let currentColumns = [];
    let currentData = [];
    let currentPage = 0;
    let pageSize = 10;
    let fieldMetadata = {};
    let autoFillFields = {};
    let hiddenFields = [];
    let enumValues = {};

    $(document).ready(function() {
        // Database selection
        $('#databaseSelect').change(function() {
            currentDatabase = $(this).val();
            console.log('Database selected:', currentDatabase);
            
                         if (currentDatabase) {
                 $('#selectDatabase').prop('disabled', false).html('<i class="fas fa-check"></i> Select Database');
                 $('#tableSelect').html('<option value="">Choose a table...</option>').prop('disabled', true);
                 $('#insertBtn, #viewBtn').prop('disabled', true);
                 hideAllForms();
             } else {
                 $('#selectDatabase').prop('disabled', true).html('<i class="fas fa-check"></i> Select Database');
                 $('#tableSelect').html('<option value="">Choose a table...</option>').prop('disabled', true);
                 $('#insertBtn, #viewBtn').prop('disabled', true);
                 hideAllForms();
             }
        });

                 // Table selection
         $('#tableSelect').change(function() {
             currentTable = $(this).val();
             if (currentTable) {
                 loadColumns();
                 // Enable top buttons when table is selected
                 $('#insertBtn, #viewBtn').prop('disabled', false);
             } else {
                 $('#insertBtn, #viewBtn').prop('disabled', true);
             }
         });

        // Form submissions
        $('#insertDataForm').submit(function(e) {
            e.preventDefault();
            insertData();
        });

        $('#updateDataForm').submit(function(e) {
            e.preventDefault();
            updateData();
        });

        $('#deleteDataForm').submit(function(e) {
            e.preventDefault();
            deleteData();
        });

        // Pagination
        $('#prevPage').click(function() {
            if (currentPage > 0) {
                currentPage--;
                loadData();
            }
        });

        $('#nextPage').click(function() {
            currentPage++;
            loadData();
        });

        // Select database
        $('#selectDatabase').click(function() {
            if (!currentDatabase) {
                showAlert('error', 'Please select a database first');
                return;
            }
            
            console.log('Confirming selection of database:', currentDatabase);
            
            // Show loading state
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
            
            $.get('<?= Url::to(['admin/test-database-connection']) ?>', {
                database: currentDatabase,
                <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
            })
            .done(function(response) {
                console.log('Database connection response:', response);
                if (response.error) {
                    showAlert('error', response.error);
                    $('#selectDatabase').prop('disabled', false).html('<i class="fas fa-check"></i> Select Database');
                } else {
                    showAlert('success', 'Database connected successfully! Loading tables...');
                    loadTables();
                    $('#selectDatabase').prop('disabled', true).html('<i class="fas fa-check-circle"></i> Selected');
                }
            })
            .fail(function(xhr, status, error) {
                console.error('Database connection failed:', status, error);
                showAlert('error', 'Failed to connect to database: ' + error);
                $('#selectDatabase').prop('disabled', false).html('<i class="fas fa-check"></i> Select Database');
            });
        });

        // Top button functionality
        $('#insertBtn').click(function() {
            if (!currentDatabase || !currentTable) {
                showAlert('error', 'Please select a database and table first');
                return;
            }
            
            if (currentColumns.length === 0) {
                loadColumns();
                setTimeout(function() {
                    showInsertForm();
                }, 500);
            } else {
                showInsertForm();
            }
        });

        $('#viewBtn').click(function() {
            if (!currentDatabase || !currentTable) {
                showAlert('error', 'Please select a database and table first');
                return;
            }
            
            showViewForm();
        });
    });

    function loadTables() {
        console.log('Loading tables for database:', currentDatabase);
        console.log('URL:', '<?= Url::to(['admin/get-database-tables']) ?>');
        
        $.get('<?= Url::to(['admin/get-database-tables']) ?>', {
            database: currentDatabase,
            <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
        })
        .done(function(response) {
            console.log('Tables response:', response);
            
            if (response.error) {
                showAlert('error', response.error);
                return;
            }
            
            if (!response.tables || !Array.isArray(response.tables)) {
                showAlert('error', 'Invalid response format from server');
                return;
            }
            
            let options = '<option value="">Choose a table...</option>';
            response.tables.forEach(function(table) {
                options += `<option value="${table}">${table}</option>`;
            });
            
            $('#tableSelect').html(options).prop('disabled', false);
            console.log('Tables loaded successfully:', response.tables.length, 'tables');
        })
        .fail(function(xhr, status, error) {
            console.error('Failed to load tables:', status, error);
            console.error('Response:', xhr.responseText);
            showAlert('error', 'Failed to load tables: ' + error);
        });
    }

    function loadColumns() {
        console.log('Loading columns for table:', currentTable, 'in database:', currentDatabase);
        
        $.get('<?= Url::to(['admin/get-field-metadata']) ?>', {
            database: currentDatabase,
            table: currentTable,
            <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
        })
        .done(function(response) {
            console.log('Field metadata response:', response);
            
            if (response.error) {
                showAlert('error', response.error);
                return;
            }
            
            if (!response.columns || !Array.isArray(response.columns)) {
                showAlert('error', 'Invalid field metadata response format from server');
                return;
            }
            
            currentColumns = response.columns;
            fieldMetadata = response;
            autoFillFields = response.autoFillFields || {};
            hiddenFields = response.hiddenFields || [];
            enumValues = response.enumValues || {};
            
            console.log('Field metadata loaded successfully:', currentColumns.length, 'columns');
            console.log('Auto-fill fields:', autoFillFields);
            console.log('Hidden fields:', hiddenFields);
            console.log('Enum values:', enumValues);
        })
        .fail(function(xhr, status, error) {
            console.error('Failed to load field metadata:', status, error);
            console.error('Response:', xhr.responseText);
            showAlert('error', 'Failed to load field metadata: ' + error);
        });
    }

    function generateInsertFields() {
        let html = '';
        currentColumns.forEach(function(column) {
            // Skip hidden fields
            if (hiddenFields.includes(column.Field)) {
                return;
            }
            
            // Skip auto-increment primary keys
            if (column.Key === 'PRI' && column.Extra === 'auto_increment') {
                return;
            }
            
            let fieldHtml = '';
            let fieldType = 'text';
            let fieldValue = '';
            let isRequired = column.Null === 'NO' && !autoFillFields[column.Field];
            let isReadonly = false;
            
            // Check if this field should be auto-filled
            if (autoFillFields[column.Field]) {
                fieldValue = autoFillFields[column.Field];
                isReadonly = true;
                fieldType = 'text';
            }
            
            // Check if this field has enum values (dropdown)
            if (enumValues[column.Field]) {
                fieldHtml = `
                    <div class="field-group">
                        <label for="insert_${column.Field}">${column.Field}</label>
                        <select class="form-control" id="insert_${column.Field}" name="${column.Field}" ${isRequired ? 'required' : ''}>
                            <option value="">Select ${column.Field}...</option>
                            ${enumValues[column.Field].map(value => `<option value="${value}">${value}</option>`).join('')}
                        </select>
                        <small class="text-muted">Type: ${column.Type} ${isRequired ? '(Required)' : '(Optional)'}</small>
                    </div>
                `;
            } else {
                // Determine input type based on column type
                if (column.Type.includes('int') || column.Type.includes('decimal') || column.Type.includes('float')) {
                    fieldType = 'number';
                } else if (column.Type.includes('date')) {
                    fieldType = 'date';
                } else if (column.Type.includes('datetime') || column.Type.includes('timestamp')) {
                    fieldType = 'datetime-local';
                } else if (column.Type.includes('text')) {
                    fieldType = 'textarea';
                }
                
                if (fieldType === 'textarea') {
                    let textareaClass = 'form-control';
                    if (isReadonly) {
                        textareaClass += ' auto-filled-field';
                    }
                    
                    fieldHtml = `
                        <div class="field-group">
                            <label for="insert_${column.Field}">${column.Field}</label>
                            <textarea class="${textareaClass}" id="insert_${column.Field}" name="${column.Field}" 
                                      placeholder="Enter ${column.Field}" ${isRequired ? 'required' : ''} ${isReadonly ? 'readonly' : ''}>${fieldValue}</textarea>
                            <small class="text-muted">Type: ${column.Type} ${isRequired ? '(Required)' : '(Optional)'} ${isReadonly ? '(Auto-filled)' : ''}</small>
                        </div>
                    `;
                } else {
                    let inputClass = 'form-control';
                    if (isReadonly) {
                        inputClass += ' auto-filled-field';
                    }
                    
                    fieldHtml = `
                        <div class="field-group">
                            <label for="insert_${column.Field}">${column.Field}</label>
                            <input type="${fieldType}" class="${inputClass}" id="insert_${column.Field}" name="${column.Field}" 
                                   value="${fieldValue}" placeholder="Enter ${column.Field}" ${isRequired ? 'required' : ''} ${isReadonly ? 'readonly' : ''}>
                            <small class="text-muted">Type: ${column.Type} ${isRequired ? '(Required)' : '(Optional)'} ${isReadonly ? '(Auto-filled)' : ''}</small>
                        </div>
                    `;
                }
            }
            
            html += fieldHtml;
        });
        $('#insertFields').html(html);
    }

    function generateUpdateFields() {
        // Condition fields
        let conditionHtml = '';
        currentColumns.forEach(function(column) {
            if (hiddenFields.includes(column.Field)) {
                return;
            }
            
            let fieldHtml = '';
            if (enumValues[column.Field]) {
                fieldHtml = `
                    <div class="field-group">
                        <label for="condition_${column.Field}">${column.Field}</label>
                        <select class="form-control" id="condition_${column.Field}" name="condition_${column.Field}">
                            <option value="">Select ${column.Field}...</option>
                            ${enumValues[column.Field].map(value => `<option value="${value}">${value}</option>`).join('')}
                        </select>
                        <small class="text-muted">Use this field in WHERE condition</small>
                    </div>
                `;
            } else {
                fieldHtml = `
                    <div class="field-group">
                        <label for="condition_${column.Field}">${column.Field}</label>
                        <input type="text" class="form-control" id="condition_${column.Field}" name="condition_${column.Field}" 
                               placeholder="Enter ${column.Field} value">
                        <small class="text-muted">Use this field in WHERE condition</small>
                    </div>
                `;
            }
            conditionHtml += fieldHtml;
        });
        $('#updateConditionFields').html(conditionHtml);

        // Value fields
        let valueHtml = '';
        currentColumns.forEach(function(column) {
            if (column.Key === 'PRI' || hiddenFields.includes(column.Field)) {
                return;
            }
            
            let fieldHtml = '';
            if (enumValues[column.Field]) {
                fieldHtml = `
                    <div class="field-group">
                        <label for="update_${column.Field}">${column.Field}</label>
                        <select class="form-control" id="update_${column.Field}" name="update_${column.Field}">
                            <option value="">Select ${column.Field}...</option>
                            ${enumValues[column.Field].map(value => `<option value="${value}">${value}</option>`).join('')}
                        </select>
                        <small class="text-muted">New value for ${column.Field}</small>
                    </div>
                `;
            } else {
                fieldHtml = `
                    <div class="field-group">
                        <label for="update_${column.Field}">${column.Field}</label>
                        <input type="text" class="form-control" id="update_${column.Field}" name="update_${column.Field}" 
                               placeholder="Enter new value for ${column.Field}">
                        <small class="text-muted">New value for ${column.Field}</small>
                    </div>
                `;
            }
            valueHtml += fieldHtml;
        });
        $('#updateValueFields').html(valueHtml);
    }

    function generateDeleteFields() {
        let html = '';
        currentColumns.forEach(function(column) {
            if (hiddenFields.includes(column.Field)) {
                return;
            }
            
            let fieldHtml = '';
            if (enumValues[column.Field]) {
                fieldHtml = `
                    <div class="field-group">
                        <label for="delete_${column.Field}">${column.Field}</label>
                        <select class="form-control" id="delete_${column.Field}" name="delete_${column.Field}">
                            <option value="">Select ${column.Field}...</option>
                            ${enumValues[column.Field].map(value => `<option value="${value}">${value}</option>`).join('')}
                        </select>
                        <small class="text-muted">Use this field in WHERE condition</small>
                    </div>
                `;
            } else {
                fieldHtml = `
                    <div class="field-group">
                        <label for="delete_${column.Field}">${column.Field}</label>
                        <input type="text" class="form-control" id="delete_${column.Field}" name="delete_${column.Field}" 
                               placeholder="Enter ${column.Field} value">
                        <small class="text-muted">Use this field in WHERE condition</small>
                    </div>
                `;
            }
            html += fieldHtml;
        });
        $('#deleteConditionFields').html(html);
    }

    function insertData() {
        const data = {};
        
        // Add auto-filled fields
        Object.keys(autoFillFields).forEach(function(field) {
            data[field] = autoFillFields[field];
        });
        
        // Add user-provided fields
        currentColumns.forEach(function(column) {
            // Skip hidden fields and auto-increment primary keys
            if (hiddenFields.includes(column.Field) || (column.Key === 'PRI' && column.Extra === 'auto_increment')) {
                return;
            }
            
            // Skip auto-filled fields as they're already added
            if (autoFillFields[column.Field]) {
                return;
            }
            
            const value = $(`#insert_${column.Field}`).val();
            if (value !== '') {
                data[column.Field] = value;
            }
        });

        console.log('Inserting data:', data);

        $.post('<?= Url::to(['admin/insert-data']) ?>', {
            database: currentDatabase,
            table: currentTable,
            data: data,
            <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
        })
        .done(function(response) {
            if (response.error) {
                showAlert('error', response.error);
            } else {
                showAlert('success', response.message);
                $('#insertDataForm')[0].reset();
            }
        })
        .fail(function() {
            showAlert('error', 'Failed to insert data');
        });
    }

    function updateData() {
        const data = {};
        const condition = {};
        
        currentColumns.forEach(function(column) {
            const conditionValue = $(`#condition_${column.Field}`).val();
            const updateValue = $(`#update_${column.Field}`).val();
            
            if (conditionValue !== '') {
                condition[column.Field] = conditionValue;
            }
            
            if (updateValue !== '' && column.Key !== 'PRI') {
                data[column.Field] = updateValue;
            }
        });

        if (Object.keys(condition).length === 0) {
            showAlert('error', 'Please specify at least one condition');
            return;
        }

        if (Object.keys(data).length === 0) {
            showAlert('error', 'Please specify at least one value to update');
            return;
        }

        $.post('<?= Url::to(['admin/update-data']) ?>', {
            database: currentDatabase,
            table: currentTable,
            data: data,
            condition: condition,
            <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
        })
        .done(function(response) {
            if (response.error) {
                showAlert('error', response.error);
            } else {
                showAlert('success', response.message);
                $('#updateDataForm')[0].reset();
            }
        })
        .fail(function() {
            showAlert('error', 'Failed to update data');
        });
    }

    function deleteData() {
        const condition = {};
        
        currentColumns.forEach(function(column) {
            const value = $(`#delete_${column.Field}`).val();
            if (value !== '') {
                condition[column.Field] = value;
            }
        });

        if (Object.keys(condition).length === 0) {
            showAlert('error', 'Please specify at least one condition');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('<?= Url::to(['admin/delete-data']) ?>', {
                    database: currentDatabase,
                    table: currentTable,
                    condition: condition,
                    <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
                })
                .done(function(response) {
                    if (response.error) {
                        showAlert('error', response.error);
                    } else {
                        showAlert('success', response.message);
                        $('#deleteDataForm')[0].reset();
                    }
                })
                .fail(function() {
                    showAlert('error', 'Failed to delete data');
                });
            }
        });
    }

    function loadData() {
        $.get('<?= Url::to(['admin/view-data']) ?>', {
            database: currentDatabase,
            table: currentTable,
            limit: pageSize,
            offset: currentPage * pageSize,
            <?= Yii::$app->request->csrfParam ?>: '<?= Yii::$app->request->csrfToken ?>'
        })
        .done(function(response) {
            if (response.error) {
                showAlert('error', response.error);
                return;
            }
            
            currentData = response.data;
            displayData(response);
        })
        .fail(function() {
            showAlert('error', 'Failed to load data');
        });
    }

    function displayData(response) {
        // Update pagination
        const totalPages = Math.ceil(response.total_count / pageSize);
        $('#pageInfo').text(`Page ${currentPage + 1} of ${totalPages} (${response.total_count} total records)`);
        $('#prevPage').prop('disabled', currentPage === 0);
        $('#nextPage').prop('disabled', currentPage >= totalPages - 1);

        // Generate table header
        let headerHtml = '<tr>';
        response.columns.forEach(function(column) {
            headerHtml += `<th>${column}</th>`;
        });
        headerHtml += '</tr>';
        $('#tableHeader').html(headerHtml);

        // Generate table body
        let bodyHtml = '';
        response.data.forEach(function(row) {
            bodyHtml += '<tr>';
            response.columns.forEach(function(column) {
                bodyHtml += `<td>${row[column] || ''}</td>`;
            });
            bodyHtml += '</tr>';
        });
        $('#tableBody').html(bodyHtml);
    }

    function hideAllForms() {
        $('#insertForm, #updateForm, #deleteForm, #dataView').hide();
    }

    function showAlert(type, message) {
        Swal.fire({
            icon: type,
            title: type === 'success' ? 'Success!' : 'Error!',
            text: message,
            timer: type === 'success' ? 3000 : undefined,
            timerProgressBar: type === 'success'
        });
    }

    function showInsertForm() {
        hideAllForms();
        $('#insertForm').show();
        generateInsertFields();
    }

    function showViewForm() {
        hideAllForms();
        $('#dataView').show();
        loadData();
    }
})(jQuery);
</script> 