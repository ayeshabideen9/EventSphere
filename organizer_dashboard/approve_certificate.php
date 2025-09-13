<?php
include("header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Generator</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        h1, h2, h3 {
            margin-bottom: 1rem;
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
        }
        
        .sidebar {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            height: fit-content;
        }
        
        .nav-item {
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-item.active {
            background-color: var(--primary);
            color: white;
        }
        
        .nav-item:hover:not(.active) {
            background-color: #e9ecef;
        }
        
        .main-content {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .card {
            background-color: var(--light);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .certificate-request {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        .certificate-preview {
            text-align: center;
            padding: 30px;
            background-color: #f8f9fa;
            border-radius: 10px;
            margin: 20px 0;
            display: none;
        }
        
        .certificate {
            width: 800px;
            height: 600px;
            background: white;
            border: 20px solid #f0f0f0;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%233a0ca3' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .certificate h1 {
            font-size: 42px;
            color: var(--secondary);
            margin-top: 80px;
            font-family: 'Times New Roman', serif;
        }
        
        .certificate h2 {
            font-size: 28px;
            color: var(--dark);
            margin: 30px 0;
            font-weight: normal;
            font-family: 'Georgia', serif;
        }
        
        .certificate p {
            font-size: 20px;
            margin: 15px 0;
            color: var(--gray);
        }
        
        .recipient-name {
            font-size: 32px !important;
            color: var(--primary) !important;
            font-weight: bold;
            margin: 40px 0 !important;
            font-family: 'Cambria', serif;
        }
        
        .certificate-footer {
            position: absolute;
            bottom: 60px;
            width: 100%;
            display: flex;
            justify-content: space-around;
        }
        
        .signature {
            text-align: center;
            border-top: 1px solid var(--gray);
            padding-top: 10px;
            width: 200px;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-pending {
            background-color: #ffeaa7;
            color: #d35400;
        }
        
        .badge-approved {
            background-color: #d1f7c4;
            color: #27ae60;
        }
        
        .badge-rejected {
            background-color: #ffcfd2;
            color: #c0392b;
        }
        
        .view-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .toggle-btn {
            padding: 8px 16px;
            background-color: #e9ecef;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .toggle-btn.active {
            background-color: var(--primary);
            color: white;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 10px;
        }
        
        .stat-card p {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary);
        }
        
        @media (max-width: 900px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .certificate {
                width: 100%;
                height: auto;
                padding: 20px;
            }
            
            .certificate h1 {
                font-size: 32px;
                margin-top: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Certificate Generator</h1>
            <p>Organizer Dashboard</p>
        </header>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Pending Requests</h3>
                <p id="pending-count">5</p>
            </div>
            <div class="stat-card">
                <h3>Approved Certificates</h3>
                <p id="approved-count">12</p>
            </div>
            <div class="stat-card">
                <h3>Total Generated</h3>
                <p id="total-count">17</p>
            </div>
        </div>
        
        <div class="dashboard">
            <div class="sidebar">
                <h3>Dashboard</h3>
                <div class="nav-item active" data-view="requests">
                    <span>📋</span> Certificate Requests
                </div>
                <div class="nav-item" data-view="approved">
                    <span>✅</span> Approved Certificates
                </div>
                <div class="nav-item" data-view="templates">
                    <span>🎨</span> Certificate Templates
                </div>
                <div class="nav-item" data-view="settings">
                    <span>⚙️</span> Settings
                </div>
            </div>
            
            <div class="main-content">
                <div class="view-toggle">
                    <button class="toggle-btn active" data-view="list">List View</button>
                    <button class="toggle-btn" data-view="preview">Preview</button>
                </div>
                
                <div id="requests-view">
                    <h2>Certificate Requests</h2>
                    <div class="certificate-request card">
                        <div>
                            <h3>John Doe</h3>
                            <p>Web Development Bootcamp - Completion Certificate</p>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                        <div>
                            <button class="btn btn-primary view-btn" data-id="1">View</button>
                            <button class="btn btn-success approve-btn" data-id="1">Approve</button>
                            <button class="btn btn-danger reject-btn" data-id="1">Reject</button>
                        </div>
                    </div>
                    
                    <div class="certificate-request card">
                        <div>
                            <h3>Jane Smith</h3>
                            <p>Data Science Workshop - Participation Certificate</p>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                        <div>
                            <button class="btn btn-primary view-btn" data-id="2">View</button>
                            <button class="btn btn-success approve-btn" data-id="2">Approve</button>
                            <button class="btn btn-danger reject-btn" data-id="2">Reject</button>
                        </div>
                    </div>
                    
                    <div class="certificate-request card">
                        <div>
                            <h3>Robert Johnson</h3>
                            <p>Digital Marketing Course - Excellence Certificate</p>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                        <div>
                            <button class="btn btn-primary view-btn" data-id="3">View</button>
                            <button class="btn btn-success approve-btn" data-id="3">Approve</button>
                            <button class="btn btn-danger reject-btn" data-id="3">Reject</button>
                        </div>
                    </div>
                </div>
                
                <div id="approved-view" style="display: none;">
                    <h2>Approved Certificates</h2>
                    <div class="certificate-request card">
                        <div>
                            <h3>Emily Wilson</h3>
                            <p>UI/UX Design Masterclass - Completion Certificate</p>
                            <span class="badge badge-approved">Approved</span>
                        </div>
                        <div>
                            <button class="btn btn-primary view-btn" data-id="4">View</button>
                            <button class="btn btn-success download-btn" data-id="4">Download PDF</button>
                        </div>
                    </div>
                    
                    <div class="certificate-request card">
                        <div>
                            <h3>Michael Brown</h3>
                            <p>Python Programming Course - Excellence Certificate</p>
                            <span class="badge badge-approved">Approved</span>
                        </div>
                        <div>
                            <button class="btn btn-primary view-btn" data-id="5">View</button>
                            <button class="btn btn-success download-btn" data-id="5">Download PDF</button>
                        </div>
                    </div>
                </div>
                
                <div class="certificate-preview" id="certificate-preview">
                    <h2>Certificate Preview</h2>
                    <div class="certificate" id="certificate">
                        <h1>CERTIFICATE OF COMPLETION</h1>
                        <h2>This is to certify that</h2>
                        <p class="recipient-name" id="preview-name">John Doe</p>
                        <p>has successfully completed the</p>
                        <h2>Web Development Bootcamp</h2>
                        <p>with dedication and outstanding performance</p>
                        
                        <div class="certificate-footer">
                            <div class="signature">
                                <p>_________________________</p>
                                <p>Instructor Name</p>
                            </div>
                            <div class="signature">
                                <p>_________________________</p>
                                <p>Date: October 25, 2023</p>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <button class="btn btn-primary" id="back-btn">Back to List</button>
                        <button class="btn btn-success" id="download-pdf-btn">Download as PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize the jsPDF object
        const { jsPDF } = window.jspdf;
        
        // DOM elements
        const navItems = document.querySelectorAll('.nav-item');
        const toggleBtns = document.querySelectorAll('.toggle-btn');
        const approveBtns = document.querySelectorAll('.approve-btn');
        const rejectBtns = document.querySelectorAll('.reject-btn');
        const viewBtns = document.querySelectorAll('.view-btn');
        const downloadBtns = document.querySelectorAll('.download-btn');
        const backBtn = document.getElementById('back-btn');
        const downloadPdfBtn = document.getElementById('download-pdf-btn');
        const requestsView = document.getElementById('requests-view');
        const approvedView = document.getElementById('approved-view');
        const certificatePreview = document.getElementById('certificate-preview');
        const previewName = document.getElementById('preview-name');
        
        // Navigation
        navItems.forEach(item => {
            item.addEventListener('click', () => {
                navItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
                
                if (item.dataset.view === 'requests') {
                    requestsView.style.display = 'block';
                    approvedView.style.display = 'none';
                    certificatePreview.style.display = 'none';
                } else if (item.dataset.view === 'approved') {
                    requestsView.style.display = 'none';
                    approvedView.style.display = 'block';
                    certificatePreview.style.display = 'none';
                }
            });
        });
        
        // Toggle buttons
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                toggleBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                if (btn.dataset.view === 'list') {
                    certificatePreview.style.display = 'none';
                    if (document.querySelector('.nav-item.active').dataset.view === 'requests') {
                        requestsView.style.display = 'block';
                    } else {
                        approvedView.style.display = 'block';
                    }
                } else {
                    requestsView.style.display = 'none';
                    approvedView.style.display = 'none';
                    certificatePreview.style.display = 'block';
                }
            });
        });
        
        // View certificate
        viewBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const requestElement = btn.closest('.certificate-request');
                const name = requestElement.querySelector('h3').textContent;
                
                previewName.textContent = name;
                
                document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
                document.querySelector('[data-view="preview"]').classList.add('active');
                
                requestsView.style.display = 'none';
                approvedView.style.display = 'none';
                certificatePreview.style.display = 'block';
            });
        });
        
        // Back to list
        backBtn.addEventListener('click', () => {
            certificatePreview.style.display = 'none';
            if (document.querySelector('.nav-item.active').dataset.view === 'requests') {
                requestsView.style.display = 'block';
            } else {
                approvedView.style.display = 'block';
            }
            
            document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
            document.querySelector('[data-view="list"]').classList.add('active');
        });
        
        // Approve certificate
        approveBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const requestElement = btn.closest('.certificate-request');
                const badge = requestElement.querySelector('.badge');
                
                badge.textContent = 'Approved';
                badge.className = 'badge badge-approved';
                
                requestElement.querySelector('.approve-btn').style.display = 'none';
                requestElement.querySelector('.reject-btn').style.display = 'none';
                
                // Update counts
                document.getElementById('pending-count').textContent = 
                    parseInt(document.getElementById('pending-count').textContent) - 1;
                document.getElementById('approved-count').textContent = 
                    parseInt(document.getElementById('approved-count').textContent) + 1;
                
                alert('Certificate approved successfully!');
            });
        });
        
        rejectBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const requestElement = btn.closest('.certificate-request');
                const badge = requestElement.querySelector('.badge');
                
                badge.textContent = 'Rejected';
                badge.className = 'badge badge-rejected';
                
                requestElement.querySelector('.approve-btn').style.display = 'none';
                requestElement.querySelector('.reject-btn').style.display = 'none';
                
                document.getElementById('pending-count').textContent = 
                    parseInt(document.getElementById('pending-count').textContent) - 1;
                
                alert('Certificate request rejected.');
            });
        });
        
        downloadPdfBtn.addEventListener('click', () => {
            const certificate = document.getElementById('certificate');
            
            html2canvas(certificate).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('landscape', 'px', [canvas.width, canvas.height]);
                
                const imgProps = pdf.getImageProperties(imgData);
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
                
                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                pdf.save('certificate.pdf');
            });
        });
        
        downloadBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                alert('Downloading certificate PDF...');
            });
        });
    </script>
</body>
</html>