<?php
?>
    </div> <!-- Tutup container dari header -->
    
    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-book-reader"></i>
                    <span>Sistem Manajemen Toko Buku IBD</span>
                </div>
                
                <div class="footer-info">
                    <p><i class="fas fa-graduation-cap"></i> UAS Implementasi Basis Data</p>
                    <p><i class="fas fa-user-graduate"></i> 24.N1.0004 - Marcella Adelia Putri</p>
                    <p><i class="fas fa-calendar"></i> <?php echo date('Y'); ?> - Soegijapranata Catholic University</p>
                </div>
                
                <div class="footer-copyright">
                    <p>&copy; <?php echo date('Y'); ?> Sistem Manajemen Toko Buku. All rights reserved.</p>
                    <p class="mt-2">Dibuat dengan <span class="heart"><i class="fas fa-heart"></i></span> untuk UAS Implementasi Basis Data</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        /* ============================================
           FOOTER STYLES
           ============================================ */
        .main-footer {
            background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
            color: var(--pearl);
            padding: 50px 0 25px;
            margin-top: auto;
            position: relative;
            overflow: hidden;
        }

        .main-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--marigold), var(--buff));
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .footer-logo {
            font-size: 2rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .footer-logo i {
            color: var(--buff);
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--marigold), var(--buff));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .footer-info {
            margin-bottom: 25px;
            line-height: 1.8;
            font-size: 15px;
            max-width: 600px;
        }

        .footer-info p {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer-info i {
            color: var(--marigold);
            font-size: 16px;
            width: 20px;
        }

        .footer-copyright {
            padding-top: 25px;
            border-top: 1px solid rgba(235, 221, 197, 0.2);
            width: 100%;
            font-size: 14px;
            color: rgba(235, 221, 197, 0.8);
        }

        .footer-copyright p {
            margin-bottom: 5px;
        }

        .footer-copyright .heart {
            color: #ff6b6b;
            animation: heartbeat 1.5s ease infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ============================================
           CARD, BUTTON, FORM & TABLE STYLES
           ============================================ */
        .card {
            border: none;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--card-shadow);
            transition: all var(--transition-speed) var(--transition-smooth);
            margin-bottom: 25px;
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
            overflow: hidden;
            position: relative;
            border: 1px solid var(--pearl);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--marigold), var(--buff));
        }

        .card-header {
            background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
            border-bottom: none;
            padding: 20px 25px;
            font-weight: 600;
            color: var(--white);
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0 !important;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header i {
            color: var(--buff);
            font-size: 18px;
        }

        .card-body {
            padding: 25px;
        }

        /* Button Styles */
        .btn {
            border-radius: var(--border-radius);
            font-weight: 600;
            padding: 10px 22px;
            transition: all var(--transition-speed) var(--transition-smooth);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
            z-index: -1;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 14px;
            border-radius: var(--border-radius-sm);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--marigold) 0%, var(--marigold-dark) 100%);
            border-color: var(--marigold);
            color: white;
            box-shadow: 0 4px 12px rgba(229, 157, 44, 0.25);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--marigold-dark) 0%, var(--marigold) 100%);
            border-color: var(--marigold-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(229, 157, 44, 0.35);
        }

        .btn-outline-primary {
            color: var(--marigold);
            border-color: var(--marigold);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: linear-gradient(135deg, var(--marigold) 0%, var(--marigold-dark) 100%);
            border-color: var(--marigold);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(229, 157, 44, 0.25);
        }

        .btn-outline-success {
            color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-outline-success:hover {
            background-color: var(--success-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-info {
            color: var(--police-blue);
            border-color: var(--police-blue);
        }

        .btn-outline-info:hover {
            background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(46, 67, 101, 0.25);
        }

        .btn-outline-warning {
            color: var(--citrine-brown);
            border-color: var(--citrine-brown);
        }

        .btn-outline-warning:hover {
            background: linear-gradient(135deg, var(--citrine-brown) 0%, var(--citrine-light) 100%);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-indigo {
            color: var(--police-blue);
            border-color: var(--police-blue);
        }

        .btn-outline-indigo:hover {
            background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(46, 67, 101, 0.25);
        }

        /* Icon & Badge Styles */
        .icon-wrapper {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
            border: 2px solid var(--pearl);
            position: relative;
            overflow: hidden;
        }

        .icon-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.8), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s var(--transition-smooth);
        }

        .icon-wrapper:hover::before {
            transform: translateX(100%);
        }

        .stat-icon {
            font-size: 30px;
            position: relative;
            z-index: 2;
        }

        /* Badge Styles */
        .badge {
            padding: 6px 14px;
            font-weight: 600;
            border-radius: 20px;
            font-size: 13px;
            letter-spacing: 0.3px;
            border: 1px solid transparent;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .bg-primary {
            background: linear-gradient(135deg, var(--marigold) 0%, var(--marigold-dark) 100%) !important;
            border-color: var(--marigold);
        }

        .bg-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
        }

        .bg-info {
            background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%) !important;
            border-color: var(--police-blue);
        }

        .bg-warning {
            background: linear-gradient(135deg, var(--citrine-brown) 0%, var(--citrine-light) 100%) !important;
        }

        .bg-danger {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%) !important;
        }

        .bg-indigo {
            background: linear-gradient(135deg, #6610f2 0%, #4a08b5 100%) !important;
        }

        /* Table Styles */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 1rem;
            color: var(--police-blue);
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            border: 1px solid var(--pearl);
            box-shadow: var(--card-shadow);
        }

        .table th {
            background: linear-gradient(135deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
            color: var(--white);
            font-weight: 600;
            padding: 18px 16px;
            border: none;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--marigold), var(--buff));
        }

        .table td {
            padding: 16px;
            vertical-align: middle;
            border-top: 1px solid var(--pearl);
            font-size: 14px;
        }

        .table tbody tr {
            transition: all 0.2s var(--transition-smooth);
            position: relative;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(229, 157, 44, 0.05), rgba(243, 213, 141, 0.02));
            transform: translateX(5px);
        }

        .table tbody tr:hover td {
            border-color: var(--buff);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(235, 221, 197, 0.05);
        }

        .table-striped tbody tr:nth-of-type(odd):hover {
            background: linear-gradient(135deg, rgba(229, 157, 44, 0.08), rgba(243, 213, 141, 0.03));
        }

        /* Form Styles */
        .form-control, .form-select {
            border: 2px solid var(--pearl);
            border-radius: var(--border-radius);
            padding: 12px 16px;
            font-size: 15px;
            transition: all var(--transition-speed) var(--transition-smooth);
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
            color: var(--police-blue);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--marigold);
            box-shadow: 0 0 0 0.25rem rgba(229, 157, 44, 0.25);
            background: var(--white);
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 600;
            color: var(--police-blue-dark);
            margin-bottom: 10px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--marigold);
            font-size: 14px;
        }

        .form-text {
            font-size: 13px;
            color: var(--police-blue-light);
            margin-top: 6px;
        }

        /* Alert & Message Styles */
        .alert {
            border-radius: var(--border-radius);
            border: none;
            padding: 16px 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            border-left: 4px solid transparent;
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
            box-shadow: var(--card-shadow);
            border: 1px solid var(--pearl);
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .alert-success {
            border-left-color: var(--success-color);
        }

        .alert-success::before {
            background: var(--success-color);
        }

        .alert-danger {
            border-left-color: var(--danger-color);
        }

        .alert-danger::before {
            background: var(--danger-color);
        }

        .alert-warning {
            border-left-color: var(--warning-color);
        }

        .alert-warning::before {
            background: var(--warning-color);
        }

        .alert-info {
            border-left-color: var(--info-color);
        }

        .alert-info::before {
            background: var(--info-color);
        }

        /* Responsive Footer */
        @media (max-width: 576px) {
            .footer-logo {
                font-size: 1.6rem;
                gap: 10px;
            }
            
            .footer-info {
                font-size: 14px;
            }
            
            .footer-logo i {
                font-size: 2rem;
            }
            
            .table th, .table td {
                padding: 12px 10px;
                font-size: 13px;
            }
            
            .form-control, .form-select {
                padding: 10px 14px;
                font-size: 14px;
            }
        }
    </style>

    <script>
        // ============================================
        // GENERAL UTILITY FUNCTIONS
        // ============================================

        // Confirm delete with custom message
        function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.') {
            return confirm(message);
        }

        // Show alert message
        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Insert at the top of main container
            const mainContainer = document.querySelector('.main-container');
            if (mainContainer) {
                mainContainer.insertBefore(alertDiv, mainContainer.firstChild);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.classList.remove('show');
                        setTimeout(() => alertDiv.remove(), 150);
                    }
                }, 5000);
            }
        }

        // Format currency (Rupiah)
        function formatCurrency(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // ============================================
        // NAVIGATION ACTIVE STATE
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            // Set active nav link
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link, .dropdown-item');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                    
                    // Also highlight parent dropdown if in dropdown
                    const dropdown = link.closest('.dropdown-menu');
                    if (dropdown) {
                        const dropdownToggle = dropdown.previousElementSibling;
                        if (dropdownToggle && dropdownToggle.classList.contains('dropdown-toggle')) {
                            dropdownToggle.classList.add('active');
                        }
                    }
                }
            });
            
            // Update current time in top bar
            function updateCurrentTime() {
                const now = new Date();
                const options = { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    timeZone: 'Asia/Jakarta'
                };
                
                const timeString = now.toLocaleDateString('id-ID', options);
                const timeElement = document.querySelector('.current-date');
                
                if (timeElement) {
                    timeElement.innerHTML = `<i class="far fa-calendar-alt"></i> ${timeString}`;
                }
            }
            
            // Initialize and update time every second
            updateCurrentTime();
            setInterval(updateCurrentTime, 1000);
            
            // ============================================
            // FORM VALIDATION ENHANCEMENT
            // ============================================
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    
                    form.classList.add('was-validated');
                }, false);
            });
            
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.classList.remove('show');
                        setTimeout(() => alert.remove(), 150);
                    }
                }, 5000);
            });
            
            // ============================================
            // TABLE ENHANCEMENTS
            // ============================================
            // Add row hover effects
            const tableRows = document.querySelectorAll('.table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = 'rgba(229, 157, 44, 0.05)';
                });
                
                row.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('table-active')) {
                        this.style.backgroundColor = '';
                    }
                });
            });
        });
    </script>
</body>
</html>