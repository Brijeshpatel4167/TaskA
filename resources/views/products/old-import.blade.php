<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Import - Bulk Import System</title>
    <script src="https://unpkg.com/dropzone@6/dist/dropzone-min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/dropzone@6/dist/dropzone.css" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@uppy/core@3.0.0/dist/uppy.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@uppy/xhr-upload@3.0.0/dist/uppy.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@uppy/dashboard@3.0.0/dist/uppy.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@uppy/core@3.0.0/dist/style.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@uppy/dashboard@3.0.0/dist/style.min.css" rel="stylesheet">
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
            <div id="drag-drop-area"></div>
            <div id="uploadResults"></div>
        </div>
        

        <!-- Image Gallery Section -->
        <div class="section">
            <h2>📷 3. Uploaded Images</h2>
            <div id="imageGallery" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; margin-top: 20px;"></div>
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

        // Image Upload with Uppy
        const uppy = new Uppy.Core({
            restrictions: {
                maxFileSize: 100 * 1024 * 1024, // 100MB
                allowedFileTypes: ['image/*']
            },
            autoProceed: false,
        });

        const dashboard = new Uppy.Dashboard({
            target: '#drag-drop-area',
            inline: true,
            width: '100%',
            height: 300,
            proudlyDisplayPoweredByUppy: false,
            note: 'PNG, JPG, GIF up to 100MB. Chunked uploads supported.'
        });

        uppy.use(dashboard);

        // Custom XHR Upload with chunking
        uppy.use(Uppy.XHRUpload, {
            endpoint: '{{ route("upload.init") }}',
            method: 'post',
            formData: true,
            fieldName: 'chunk',
            chunkSize: 5 * 1024 * 1024, // 5MB chunks
            retryDelays: [1000, 3000, 5000],
            getUploadParameters: (file) => {
                return {
                    url: '{{ route("upload.init") }}',
                    method: 'post',
                    fields: {
                        filename: file.name,
                        originalName: file.name,
                        mimeType: file.type,
                        fileSize: file.size,
                        totalChunks: Math.ceil(file.size / (5 * 1024 * 1024)),
                        checksum: file.data.checksum
                    }
                };
            }
        });

        uppy.on('upload-success', (file, response) => {
            const uploadResults = document.getElementById('uploadResults');
            uploadResults.innerHTML = `
                <div class="results success">
                    <h3>✅ Upload Successful!</h3>
                    <p><strong>File:</strong> ${file.name}</p>
                    <p><strong>Image ID:</strong> ${response.body.image.id}</p>
                    <img src="${response.body.image.url}" style="max-width: 200px; max-height: 200px; border-radius: 5px; margin: 10px 0;">
                </div>
            `;
            
            // Add to gallery
            const gallery = document.getElementById('imageGallery');
            gallery.innerHTML += `
                <div style="text-align: center;">
                    <img src="${response.body.image.url}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 5px;">
                    <p style="margin-top: 5px; font-size: 0.9rem;">${file.name}</p>
                </div>
            `;
        });

        uppy.on('upload-error', (file, error) => {
            const uploadResults = document.getElementById('uploadResults');
            uploadResults.innerHTML = `
                <div class="results error">
                    <h3>❌ Upload Failed</h3>
                    <p><strong>File:</strong> ${file.name}</p>
                    <p><strong>Error:</strong> ${error}</p>
                </div>
            `;
        });

        uppy.on('upload-progress', (file, progress) => {
            console.log('Upload progress:', file.name, progress);
        });
    </script>
</body>
</html>