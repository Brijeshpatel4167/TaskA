<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Import System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            padding: 60px 20px;
            color: white;
        }

        .header h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 60px 0;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #667eea;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
        }

        .feature-card p {
            color: #666;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn:hover {
            background: #764ba2;
            transform: scale(1.05);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-outline:hover {
            background: white;
            color: #667eea;
        }

        .stats {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 15px;
            margin: 60px 0;
            text-align: center;
            color: white;
        }

        .stats h2 {
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #fff;
        }

        .footer {
            text-align: center;
            padding: 40px 20px;
            color: white;
            opacity: 0.8;
        }

        .quick-actions {
            text-align: center;
            margin: 40px 0;
        }

        .quick-actions .btn {
            margin: 0 10px;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5rem;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
            
            .quick-actions .btn {
                display: block;
                margin: 10px auto;
                max-width: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>🚀 Product Import System</h1>
            <p>Efficiently manage your product catalog with bulk CSV imports and advanced image processing</p>
            <div class="quick-actions">
                <a href="{{ route('products.import') }}" class="btn">Get Started</a>
                <a href="{{ route('products.import.template') }}" class="btn btn-outline">Download Template</a>
            </div>
        </div>

        <!-- Features Section -->
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Bulk Product Import</h3>
                <p>Import thousands of products at once using CSV files. Supports upsert operations and handles duplicates intelligently.</p>
                <a href="{{ route('products.import') }}" class="btn">Import Products</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🖼️</div>
                <h3>Drag & Drop Upload</h3>
                <p>Upload product images with our chunked upload system. Supports resume, checksum validation, and multiple image sizes.</p>
                <a href="{{ route('products.import') }}#upload" class="btn">Upload Images</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>High Performance</h3>
                <p>Optimized for large datasets. Process 10,000+ products efficiently with progress tracking and error handling.</p>
                <a href="{{ route('products.import') }}" class="btn">See Performance</a>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats">
            <h2>System Capabilities</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>10,000+</h3>
                    <p>Products per Import</p>
                </div>
                <div class="stat-item">
                    <h3>3</h3>
                    <p>Image Variants</p>
                </div>
                <div class="stat-item">
                    <h3>100%</h3>
                    <p>Resumable Uploads</p>
                </div>
                <div class="stat-item">
                    <h3>∞</h3>
                    <p>Concurrent Users</p>
                </div>
            </div>
        </div>

        <!-- Quick Start Guide -->
        <div class="feature-card">
            <h3>🚀 Quick Start Guide</h3>
            <div style="text-align: left; margin: 20px 0;">
                <div style="margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <strong>1. Download Template</strong>
                    <p>Start with our CSV template to ensure proper formatting</p>
                </div>
                <div style="margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <strong>2. Prepare Your Data</strong>
                    <p>Fill in product details: SKU, name, price, and optional image filenames</p>
                </div>
                <div style="margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <strong>3. Upload Images</strong>
                    <p>Drag and drop product images to generate multiple size variants</p>
                </div>
                <div style="margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <strong>4. Import Products</strong>
                    <p>Upload your CSV file and watch the system process your data</p>
                </div>
            </div>
            <a href="{{ route('products.import') }}" class="btn">Start Importing Now</a>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2024 Product Import System. Built with Laravel & Bootstrap.</p>
        </div>
    </div>

    <script>
        // Simple animation for stats
        function animateStats() {
            const statItems = document.querySelectorAll('.stat-item h3');
            statItems.forEach(stat => {
                const target = parseInt(stat.textContent);
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.round(current).toLocaleString();
                }, 50);
            });
        }

        // Intersection Observer for animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    observer.unobserve(entry.target);
                }
            });
        });

        observer.observe(document.querySelector('.stats'));

        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>