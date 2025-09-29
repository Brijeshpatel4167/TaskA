<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Import - Bulk Import System</title>
    <style>
        /* Navigation Styles */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .section {
            margin-bottom: 40px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .results {
            display: none;
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
        }
        .results.success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        .results.error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .progress-bar {
            width: 100%;
            height: 20px;
            background-color: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }
        .progress-fill {
            height: 100%;
            background-color: #4CAF50;
            transition: width 0.3s ease;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background: #764ba2;
        }
        
        /* Drag & Drop Styles */
        .drop-zone {
            border: 3px dashed #667eea;
            padding: 60px 20px;
            text-align: center;
            border-radius: 15px;
            background: #f8f9ff;
            cursor: pointer;
            transition: all 0.3s;
            margin: 20px 0;
        }
        .drop-zone:hover {
            background: #eef2ff;
            border-color: #4f46e5;
        }
        .drop-zone.dragover {
            background: #eef2ff;
            border-color: #4f46e5;
            transform: scale(1.02);
        }
        .drop-zone-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .drop-zone-text h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .drop-zone-text p {
            color: #666;
            margin: 5px 0;
        }
        .file-input {
            display: none;
        }
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .gallery-item {
            text-align: center;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            background: white;
        }
        .gallery-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ url('/') }}" class="nav-brand">🏠 Product Import System</a>
            <div class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ route('products.import') }}">Import Products</a>
                <a href="{{ route('products.import.template') }}">Download Template</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Product Import Dashboard</h1>
        
        <!-- CSV Import Section -->
        <div class="section" id="import">
            <h2>📦 1. Import Products CSV</h2>
            <p>
                <a href="{{ route('products.import.template') }}" class="btn">Download CSV Template</a>
            </p>
            <form id="csvImportForm" enctype="multipart/form-data">
                @csrf
                <div style="margin: 15px 0;">
                    <label for="csv_file" style="display: block; margin-bottom: 5px; font-weight: bold;">Select CSV File:</label>
                    <input type="file" id="csv_file" name="csv_file" accept=".csv,.txt" required style="padding: 8px;">
                </div>
                <button type="submit" id="importBtn" class="btn">Start Import</button>
            </form>
            <div id="importResults" class="results"></div>
            <div id="importProgress" style="display: none;">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 0%"></div>
                </div>
                <div id="progressText">Processing...</div>
            </div>
        </div>

        <!-- Image Upload Section -->
        <div class="section" id="upload">
            <h2>🖼️ 2. Upload Product Images</h2>
            <p>Drag and drop your product images here. Supports chunked uploads and automatic resizing.</p>
            
            <!-- Simple Drag & Drop Zone -->
            <div class="drop-zone" id="dropZone">
                <div class="drop-zone-icon">📁</div>
                <div class="drop-zone-text">
                    <h3>Drop Your Images Here</h3>
                    <p>or <span style="color: #667eea; text-decoration: underline; cursor: pointer;">click to browse</span></p>
                    <p style="font-size: 14px; color: #888;">Supports JPG, PNG, GIF • Max 100MB</p>
                </div>
                <input type="file" id="fileInput" class="file-input" multiple accept="image/*">
            </div>

            <div id="uploadProgress" style="display: none; margin: 20px 0;">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 0%"></div>
                </div>
                <div id="uploadProgressText">0%</div>
            </div>
            
            <div id="uploadResults"></div>
        </div>

        <!-- Image Gallery Section -->
        <div class="section">
            <h2>📷 3. Uploaded Images</h2>
            <div id="imageGallery" class="image-gallery"></div>
        </div>
    </div>

    <script>
        // CSV Import
        document.getElementById('csvImportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const importBtn = document.getElementById('importBtn');
            const resultsDiv = document.getElementById('importResults');
            const progressDiv = document.getElementById('importProgress');
            
            importBtn.disabled = true;
            resultsDiv.style.display = 'none';
            progressDiv.style.display = 'block';
            
            fetch('{{ route("products.import.process") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                progressDiv.style.display = 'none';
                importBtn.disabled = false;
                
                if (data.success) {
                    resultsDiv.className = 'results success';
                    resultsDiv.innerHTML = `
                        <h3>✅ Import Completed!</h3>
                        <p><strong>Total:</strong> ${data.results.total} rows processed</p>
                        <p><strong>✅ Imported:</strong> ${data.results.imported} new products</p>
                        <p><strong>🔄 Updated:</strong> ${data.results.updated} existing products</p>
                        <p><strong>❌ Invalid:</strong> ${data.results.invalid} rows with errors</p>
                        <p><strong>⚠️ Duplicates:</strong> ${data.results.duplicates} duplicate SKUs in file</p>
                        ${data.results.errors.length ? '<div style="margin-top: 15px;"><strong>Error Details:</strong><br>' + data.results.errors.join('<br>') + '</div>' : ''}
                    `;
                } else {
                    resultsDiv.className = 'results error';
                    resultsDiv.innerHTML = `<h3>❌ Import Failed</h3><p>${data.message}</p>`;
                }
                resultsDiv.style.display = 'block';
            })
            .catch(error => {
                progressDiv.style.display = 'none';
                importBtn.disabled = false;
                resultsDiv.className = 'results error';
                resultsDiv.innerHTML = `<h3>❌ Import Error</h3><p>${error.message}</p>`;
                resultsDiv.style.display = 'block';
            });
        });

        // Simple Drag & Drop Image Upload
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const uploadProgress = document.getElementById('uploadProgress');
        const uploadProgressText = document.getElementById('uploadProgressText');
        const progressFill = uploadProgress.querySelector('.progress-fill');

        // Click to browse
        dropZone.addEventListener('click', () => fileInput.click());

        // Drag over effects
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        // Drag leave effects
        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
        });

        // Handle drop
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFiles(files);
            }
        });

        // Handle file input change
        fileInput.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });

        function handleFiles(files) {
            for (let file of files) {
                if (file.type.startsWith('image/')) {
                    uploadFile(file);
                } else {
                    alert(`❌ ${file.name} is not an image file. Please upload only images.`);
                }
            }
        }

        function uploadFile(file) {
            // Show progress
            uploadProgress.style.display = 'block';
            progressFill.style.width = '0%';
            uploadProgressText.textContent = `Starting upload: ${file.name}`;
            
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            // Create XMLHttpRequest for progress tracking
            const xhr = new XMLHttpRequest();
            
            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    const percentComplete = (e.loaded / e.total) * 100;
                    progressFill.style.width = percentComplete + '%';
                    uploadProgressText.textContent = `Uploading ${file.name}: ${Math.round(percentComplete)}%`;
                }
            });

            xhr.addEventListener('load', () => {
                if (xhr.status === 200) {
                    const data = JSON.parse(xhr.responseText);
                    
                    if (data.success) {
                        progressFill.style.width = '100%';
                        uploadProgressText.textContent = 'Processing image variants...';
                        
                        // Show success after a delay
                        setTimeout(() => {
                            uploadProgress.style.display = 'none';
                            showUploadSuccess(file, data.image);
                        }, 1000);
                    } else {
                        throw new Error(data.message);
                    }
                } else {
                    throw new Error('Upload failed with status: ' + xhr.status);
                }
            });

            xhr.addEventListener('error', () => {
                uploadProgress.style.display = 'none';
                showUploadError(file, 'Network error occurred');
            });

            // Use the simple upload route
            xhr.open('POST', '/upload/simple');
            xhr.send(formData);
        }

        function showUploadSuccess(file, image) {
            const resultsDiv = document.getElementById('uploadResults');
            const gallery = document.getElementById('imageGallery');
            
            resultsDiv.innerHTML = `
                <div class="results success">
                    <h3>✅ Upload Successful!</h3>
                    <p><strong>File:</strong> ${file.name}</p>
                    <p><strong>Image ID:</strong> ${image.id}</p>
                    <img src="${image.url}" style="max-width: 200px; max-height: 200px; border-radius: 5px; margin: 10px 0;">
                    <p><strong>Variants Created:</strong> Original, 256px, 512px, 1024px</p>
                </div>
            `;
            
            // Add to gallery
            gallery.innerHTML += `
                <div class="gallery-item">
                    <img src="${image.url}" 
                         onclick="showImageInfo(${image.id}, '${file.name}')"
                         alt="${file.name}">
                    <p style="margin-top: 8px; font-size: 12px; word-break: break-all;">${file.name}</p>
                    <small style="color: #666;">ID: ${image.id}</small>
                </div>
            `;
        }

        function showUploadError(file, error) {
            const resultsDiv = document.getElementById('uploadResults');
            resultsDiv.innerHTML = `
                <div class="results error">
                    <h3>❌ Upload Failed</h3>
                    <p><strong>File:</strong> ${file.name}</p>
                    <p><strong>Error:</strong> ${error}</p>
                </div>
            `;
        }

        function showImageInfo(imageId, filename) {
            alert(`Image Information:\n\nID: ${imageId}\nFilename: ${filename}\n\nVariants Created:\n• Original size\n• 256px width\n• 512px width\n• 1024px width`);
        }
    </script>
</body>
</html>