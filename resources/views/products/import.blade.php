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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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

        /* Image Gallery Styles */
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .gallery-item {
            text-align: center;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .gallery-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.3s ease;
        }

        .gallery-item img:hover {
            border-color: #667eea;
        }

        .image-info {
            margin-top: 10px;
        }

        .image-name {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            word-break: break-all;
            margin-bottom: 5px;
        }

        .image-details {
            font-size: 11px;
            color: #666;
            line-height: 1.3;
        }

        .image-actions {
            margin-top: 10px;
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .action-btn {
            padding: 4px 8px;
            font-size: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .action-btn:hover {
            background: #764ba2;
        }

        .empty-gallery {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .empty-gallery-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            position: relative;
            margin: 5% auto;
            padding: 20px;
            width: 90%;
            max-width: 800px;
            background: white;
            border-radius: 10px;
            text-align: center;
        }

        .close-modal {
            position: absolute;
            right: 15px;
            top: 15px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #333;
        }

        .modal-image {
            max-width: 100%;
            max-height: 500px;
            border-radius: 5px;
        }

        .modal-info {
            margin-top: 15px;
            text-align: left;
        }

        .variant-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .variant-item {
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .variant-item img {
            max-width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 3px;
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
                    <label for="csv_file" style="display: block; margin-bottom: 5px; font-weight: bold;">Select CSV
                        File:</label>
                    <input type="file" id="csv_file" name="csv_file" accept=".csv,.txt" required
                        style="padding: 8px;">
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
                    <p>or <span style="color: #667eea; text-decoration: underline; cursor: pointer;">click to
                            browse</span></p>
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
            <div id="imageGallery" class="image-gallery">
                <!-- Empty state -->
                <div class="empty-gallery" id="emptyGallery">
                    <div class="empty-gallery-icon">📷</div>
                    <h3>No Images Uploaded Yet</h3>
                    <p>Upload some images using the drag & drop area above</p>
                </div>
            </div>

            <!-- Gallery Controls -->
            <div style="margin-top: 20px; text-align: center;">
                <button class="btn" onclick="loadAllImages()" style="margin-right: 10px;">🔄 Refresh Gallery</button>
                <button class="btn" onclick="clearGallery()" style="background: #dc3545;">🗑️ Clear Gallery</button>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div id="modalContent">
                <!-- Modal content will be inserted here -->
            </div>
        </div>
    </div>

    <script>
        // Store uploaded images
        let uploadedImages = [];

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

            fetch('{{ route('products.import.process') }}', {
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
                            addImageToGallery(file, data.image);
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
            resultsDiv.innerHTML = `
                <div class="results success">
                    <h3>✅ Upload Successful!</h3>
                    <p><strong>File:</strong> ${file.name}</p>
                    <p><strong>Image ID:</strong> ${image.id}</p>
                    <img src="${image.url}" style="max-width: 200px; max-height: 200px; border-radius: 5px; margin: 10px 0;">
                    <p><strong>Variants Created:</strong> Original, 256px, 512px, 1024px</p>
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

        // Image Gallery Functions
        function addImageToGallery(file, image) {
            const gallery = document.getElementById('imageGallery');
            const emptyGallery = document.getElementById('emptyGallery');

            // Hide empty state
            if (emptyGallery) {
                emptyGallery.style.display = 'none';
            }

            // Store image data
            uploadedImages.push({
                id: image.id,
                filename: file.name,
                url: image.url,
                uploadedAt: new Date().toLocaleString()
            });

            // Create gallery item
            const galleryItem = document.createElement('div');
            galleryItem.className = 'gallery-item';
            galleryItem.innerHTML = `
                <img src="${image.url}" 
                     onclick="showImageModal(${image.id}, '${file.name.replace(/'/g, "\\'")}')"
                     alt="${file.name}">
                <div class="image-info">
                    <div class="image-name">${file.name}</div>
                    <div class="image-details">
                        ID: ${image.id}<br>
                        Uploaded: ${new Date().toLocaleTimeString()}
                    </div>
                </div>
                <div class="image-actions">
                    <button class="action-btn" onclick="viewImage(${image.id})">👁️ View</button>
                    <button class="action-btn" onclick="copyImageId(${image.id})">📋 Copy ID</button>
                </div>
            `;

            gallery.appendChild(galleryItem);
        }

        function showImageModal(imageId, filename) {
            const modal = document.getElementById('imageModal');
            const modalContent = document.getElementById('modalContent');

            const image = uploadedImages.find(img => img.id === imageId);
            if (!image) return;

            // In a real app, you'd fetch variant URLs from the server
            // For now, we'll use the main image URL for all variants
            const variantUrl = image.url;

            modalContent.innerHTML = `
                <h3>Image Details</h3>
                <img src="${variantUrl}" class="modal-image" alt="${filename}">
                <div class="modal-info">
                    <p><strong>Filename:</strong> ${filename}</p>
                    <p><strong>Image ID:</strong> ${imageId}</p>
                    <p><strong>Uploaded:</strong> ${image.uploadedAt}</p>
                    <p><strong>Available Variants:</strong></p>
                    <div class="variant-grid">
                        <div class="variant-item">
                            <img src="${variantUrl}" alt="Original">
                            <p>Original</p>
                        </div>
                        <div class="variant-item">
                            <img src="${variantUrl}" alt="256px">
                            <p>256px</p>
                        </div>
                        <div class="variant-item">
                            <img src="${variantUrl}" alt="512px">
                            <p>512px</p>
                        </div>
                        <div class="variant-item">
                            <img src="${variantUrl}" alt="1024px">
                            <p>1024px</p>
                        </div>
                    </div>
                    <div style="margin-top: 15px; text-align: center;">
                        <button class="btn" onclick="linkImageToProduct(${imageId})">🔗 Link to Product</button>
                    </div>
                </div>
            `;

            modal.style.display = 'block';
        }

        // Optional: Add product linking function
        function linkImageToProduct(imageId) {
            const productSku = prompt('Enter Product SKU to link this image to:');
            if (productSku) {
                // You would make an API call here to link the image to the product
                alert(`Image ${imageId} will be linked to product ${productSku} (Implementation needed)`);
            }
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        function viewImage(imageId) {
            const image = uploadedImages.find(img => img.id === imageId);
            if (image) {
                window.open(image.url, '_blank');
            }
        }

        function copyImageId(imageId) {
            navigator.clipboard.writeText(imageId.toString()).then(() => {
                alert(`Image ID ${imageId} copied to clipboard!`);
            });
        }

        async function loadAllImages() {
            const gallery = document.getElementById('imageGallery');
            const emptyGallery = document.getElementById('emptyGallery');

            try {
                const response = await fetch('/uploaded-images');
                const data = await response.json();

                if (data.success) {
                    // Clear existing gallery
                    const items = gallery.querySelectorAll('.gallery-item');
                    items.forEach(item => item.remove());

                    if (data.images.length === 0) {
                        if (emptyGallery) emptyGallery.style.display = 'block';
                        return;
                    }

                    // Hide empty state
                    if (emptyGallery) emptyGallery.style.display = 'none';

                    // Populate gallery with images from server
                    data.images.forEach(imageData => {
                        addServerImageToGallery(imageData);
                    });

                    alert(`✅ Gallery loaded! ${data.images.length} images found.`);
                } else {
                    throw new Error(data.message);
                }
            } catch (error) {
                alert('❌ Failed to load images: ' + error.message);
            }
        }

        // function addServerImageToGallery(imageData) {
        //     const gallery = document.getElementById('imageGallery');
        //     const emptyGallery = document.getElementById('emptyGallery');

        //     // Hide empty state
        //     if (emptyGallery) {
        //         emptyGallery.style.display = 'none';
        //     }

        //     // Store image data
        //     uploadedImages.push({
        //         id: imageData.id,
        //         filename: imageData.original_name,
        //         url: imageData.url,
        //         uploadedAt: new Date(imageData.uploaded_at).toLocaleString()
        //     });

        //     // Create gallery item
        //     const galleryItem = document.createElement('div');
        //     galleryItem.className = 'gallery-item';
        //     galleryItem.innerHTML = `
        //         <img src="${imageData.url}" 
        //             onclick="showImageModal(${imageData.id}, '${imageData.original_name.replace(/'/g, "\\'")}')"
        //             alt="${imageData.original_name}">
        //         <div class="image-info">
        //             <div class="image-name">${imageData.original_name}</div>
        //             <div class="image-details">
        //                 ID: ${imageData.id}<br>
        //                 Size: ${(imageData.file_size / 1024 / 1024).toFixed(2)} MB<br>
        //                 Uploaded: ${new Date(imageData.uploaded_at).toLocaleDateString()}
        //             </div>
        //         </div>
        //         <div class="image-actions">
        //             <button class="action-btn" onclick="viewImage(${imageData.id})">👁️ View</button>
        //             <button class="action-btn" onclick="copyImageId(${imageData.id})">📋 Copy ID</button>
        //         </div>
        //     `;

        //     gallery.appendChild(galleryItem);
        // }

        function addServerImageToGallery(imageData) {
            const gallery = document.getElementById('imageGallery');
            const emptyGallery = document.getElementById('emptyGallery');

            // Hide empty state
            if (emptyGallery) {
                emptyGallery.style.display = 'none';
            }

            // Store image data
            uploadedImages.push({
                id: imageData.id,
                filename: imageData.original_name,
                url: imageData.url,
                uploadedAt: new Date(imageData.uploaded_at).toLocaleString()
            });

            // Create gallery item
            const galleryItem = document.createElement('div');
            galleryItem.className = 'gallery-item';
            galleryItem.innerHTML = `
                <img src="${imageData.url}" 
                    onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgZmlsbD0iI2YzZjNmMyIvPjx0ZXh0IHg9IjEwMCIgeT0iNzUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+RmlsZSBOb3QgRm91bmQ8L3RleHQ+PC9zdmc+'; this.alt='Image not found'"
                    onclick="showImageModal(${imageData.id}, '${imageData.original_name.replace(/'/g, "\\'")}')"
                    alt="${imageData.original_name}">
                <div class="image-info">
                    <div class="image-name">${imageData.original_name}</div>
                    <div class="image-details">
                        ID: ${imageData.id}<br>
                        Size: ${imageData.file_size ? (imageData.file_size / 1024 / 1024).toFixed(2) + ' MB' : 'N/A'}<br>
                        Uploaded: ${new Date(imageData.uploaded_at).toLocaleDateString()}
                    </div>
                </div>
                <div class="image-actions">
                    <button class="action-btn" onclick="viewImage(${imageData.id})">👁️ View</button>
                    <button class="action-btn" onclick="copyImageId(${imageData.id})">📋 Copy ID</button>
                    <button class="action-btn" onclick="testImageUrl('${imageData.url}')" style="background: #ffc107; color: black;">🔧 Test URL</button>
                </div>
            `;

            gallery.appendChild(galleryItem);
        }

        // Test image URL function
        function testImageUrl(url) {
            fetch(url)
                .then(response => {
                    if (response.ok) {
                        alert('✅ Image URL is accessible!');
                    } else {
                        alert('❌ Image URL returned status: ' + response.status);
                    }
                })
                .catch(error => {
                    alert('❌ Cannot access image URL: ' + error.message);
                });
        }

        function clearGallery() {
            if (confirm(
                    'Are you sure you want to clear the gallery? This will only clear the view, not delete images from server.'
                )) {
                const gallery = document.getElementById('imageGallery');
                const emptyGallery = document.getElementById('emptyGallery');

                // Remove all gallery items except empty state
                const items = gallery.querySelectorAll('.gallery-item');
                items.forEach(item => item.remove());

                // Show empty state
                if (emptyGallery) {
                    emptyGallery.style.display = 'block';
                }

                uploadedImages = [];
                alert('Gallery cleared!');
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            const modal = document.getElementById('imageModal');
            if (e.target === modal) {
                closeModal();
            }
        });

        // Load existing images on page load (simulated)
        document.addEventListener('DOMContentLoaded', function() {
            loadAllImages();
        });
    </script>
</body>

</html>
