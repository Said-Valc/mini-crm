<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Обратная связь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 20px;
            background: transparent;
            min-height: 100vh;
        }
        .widget-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .alert {
            margin-top: 20px;
        }
        .file-list {
            margin-top: 10px;
        }
        .file-item {
            background: #f8f9fa;
            padding: 5px 10px;
            margin: 5px 0;
            border-radius: 5px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="widget-container">
        <div class="form-container">
            <h3 class="text-center mb-4">Обратная связь</h3>
            
            <form id="ticketForm" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Имя *</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                    <div class="invalid-feedback" id="name-error"></div>
                </div>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Телефон *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="+79123456789" required>
                    <small class="text-muted">Формат: +79123456789</small>
                    <div class="invalid-feedback" id="phone-error"></div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                    <div class="invalid-feedback" id="email-error"></div>
                </div>
                
                <div class="mb-3">
                    <label for="subject" class="form-label">Тема *</label>
                    <input type="text" class="form-control" id="subject" name="subject" required>
                    <div class="invalid-feedback" id="subject-error"></div>
                </div>
                
                <div class="mb-3">
                    <label for="content" class="form-label">Сообщение *</label>
                    <textarea class="form-control" id="content" name="content" rows="4" required></textarea>
                    <div class="invalid-feedback" id="content-error"></div>
                </div>
                
                <div class="mb-3">
                    <label for="files" class="form-label">Прикрепить файлы</label>
                    <input type="file" class="form-control" id="files" name="files[]" multiple>
                    <small class="text-muted">Максимум 10MB на файл</small>
                    <div id="file-list" class="file-list"></div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="spinner"></span>
                        Отправить
                    </button>
                </div>
            </form>
            
            <div id="alert-container"></div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const csrfToken = $('meta[name="csrf-token"]').attr('content');
            const apiUrl = '{{ url("/api/v1/tickets") }}';
            
            // Обработка выбора файлов
            $('#files').change(function() {
                const files = $(this)[0].files;
                const fileList = $('#file-list');
                fileList.empty();
                
                Array.from(files).forEach(file => {
                    const size = (file.size / 1024 / 1024).toFixed(2);
                    fileList.append(
                        `<div class="file-item">${file.name} (${size} MB)</div>`
                    );
                });
            });
            
            // Отправка формы
            $('#ticketForm').submit(function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const submitBtn = $('#submitBtn');
                const spinner = $('#spinner');
                
                // Сброс ошибок
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                $('#alert-container').empty();
                
                // Показываем спиннер
                submitBtn.prop('disabled', true);
                spinner.removeClass('d-none');
                
                $.ajax({
                    url: apiUrl,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    success: function(response) {
                        if (response.success) {
                            showAlert('success', 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.');
                            $('#ticketForm')[0].reset();
                            $('#file-list').empty();
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            Object.keys(errors).forEach(field => {
                                $(`#${field}`).addClass('is-invalid');
                                $(`#${field}-error`).text(errors[field][0]);
                            });
                            showAlert('danger', 'Пожалуйста, исправьте ошибки в форме.');
                        } else {
                            showAlert('danger', 'Произошла ошибка при отправке заявки. Попробуйте еще раз.');
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false);
                        spinner.addClass('d-none');
                    }
                });
            });
            
            function showAlert(type, message) {
                $('#alert-container').html(`
                    <div class="alert alert-${type} alert-dismissible fade show mt-3">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `);
            }
        });
    </script>
</body>
</html>