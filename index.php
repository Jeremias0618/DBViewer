<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DBViewer Pro - Dashboard Profesional de Base de Datos</title>
    
    <!-- CSS Frameworks -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
         <!-- Modern CSS with Advanced Features -->
     <style>
         :root {
             /* Modern Color Palette */
             --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
             --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
             --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
             --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
             --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
             --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
             --accent-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
             
             /* Base Colors */
             --primary-color: #667eea;
             --secondary-color: #764ba2;
             --success-color: #4facfe;
             --warning-color: #43e97b;
             --danger-color: #fa709a;
             --dark-color: #1a1a2e;
             --darker-color: #16213e;
             --light-color: #f8f9fa;
             --white-color: #ffffff;
             --gray-100: #f8f9fa;
             --gray-200: #e9ecef;
             --gray-300: #dee2e6;
             --gray-400: #ced4da;
             --gray-500: #adb5bd;
             --gray-600: #6c757d;
             --gray-700: #495057;
             --gray-800: #343a40;
             --gray-900: #212529;
             
             /* Shadows */
             --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
             --shadow-md: 0 4px 6px rgba(0,0,0,0.07);
             --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
             --shadow-xl: 0 20px 25px rgba(0,0,0,0.15);
             --shadow-2xl: 0 25px 50px rgba(0,0,0,0.25);
             --shadow-inner: inset 0 2px 4px rgba(0,0,0,0.06);
             
             /* Border Radius */
             --border-radius-sm: 6px;
             --border-radius-md: 8px;
             --border-radius-lg: 12px;
             --border-radius-xl: 16px;
             --border-radius-2xl: 24px;
             
             /* Transitions */
             --transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
             --transition-normal: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
             --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
             
             /* Spacing */
             --spacing-xs: 0.25rem;
             --spacing-sm: 0.5rem;
             --spacing-md: 1rem;
             --spacing-lg: 1.5rem;
             --spacing-xl: 2rem;
             --spacing-2xl: 3rem;
             
             /* Layout */
             --sidebar-width: 280px;
             --header-height: 70px;
             --content-padding: 2rem;
         }

                 * {
             margin: 0;
             padding: 0;
             box-sizing: border-box;
         }
 
         body {
             font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
             background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
             min-height: 100vh;
             overflow-x: hidden;
             position: relative;
             color: var(--gray-100);
         }
 
         body::before {
             content: '';
             position: fixed;
             top: 0;
             left: 0;
             width: 100%;
             height: 100%;
             background: 
                 radial-gradient(circle at 20% 80%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                 radial-gradient(circle at 80% 20%, rgba(240, 147, 251, 0.1) 0%, transparent 50%),
                 radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.08) 0%, transparent 50%);
             pointer-events: none;
             z-index: -1;
         }

                 /* Dashboard Layout */
         .dashboard-container {
             display: flex;
             min-height: 100vh;
             background: var(--dark-color);
         }
 
         /* Sidebar */
         .sidebar {
             width: var(--sidebar-width);
             background: linear-gradient(180deg, var(--darker-color) 0%, var(--dark-color) 100%);
             border-right: 1px solid rgba(255, 255, 255, 0.1);
             position: fixed;
             height: 100vh;
             left: 0;
             top: 0;
             z-index: 1000;
             transition: var(--transition-normal);
             backdrop-filter: blur(20px);
         }
 
         .sidebar-header {
             padding: var(--spacing-xl);
             border-bottom: 1px solid rgba(255, 255, 255, 0.1);
             text-align: center;
         }
 
         .sidebar-logo {
             font-size: 1.5rem;
             font-weight: 700;
             background: var(--primary-gradient);
             -webkit-background-clip: text;
             -webkit-text-fill-color: transparent;
             background-clip: text;
             margin-bottom: var(--spacing-sm);
         }
 
         .sidebar-subtitle {
             font-size: 0.875rem;
             color: var(--gray-400);
             font-weight: 400;
         }
 
         .sidebar-nav {
             padding: var(--spacing-lg) 0;
         }
 
         .nav-item {
             padding: var(--spacing-md) var(--spacing-xl);
             margin: var(--spacing-xs) var(--spacing-md);
             border-radius: var(--border-radius-md);
             cursor: pointer;
             transition: var(--transition-fast);
             display: flex;
             align-items: center;
             gap: var(--spacing-md);
             color: var(--gray-300);
         }
 
         .nav-item:hover {
             background: rgba(255, 255, 255, 0.05);
             color: var(--white-color);
             transform: translateX(4px);
         }
 
         .nav-item.active {
             background: var(--primary-gradient);
             color: var(--white-color);
             box-shadow: var(--shadow-md);
         }
 
         .nav-item i {
             width: 20px;
             text-align: center;
         }
 
         /* Main Content */
         .main-content {
             flex: 1;
             margin-left: var(--sidebar-width);
             min-height: 100vh;
             background: var(--dark-color);
         }
 
         /* Header */
         .top-header {
             height: var(--header-height);
             background: rgba(255, 255, 255, 0.02);
             border-bottom: 1px solid rgba(255, 255, 255, 0.1);
             display: flex;
             align-items: center;
             justify-content: space-between;
             padding: 0 var(--spacing-xl);
             backdrop-filter: blur(20px);
         }
 
         .header-left {
             display: flex;
             align-items: center;
             gap: var(--spacing-lg);
         }
 
         .menu-toggle {
             background: none;
             border: none;
             color: var(--gray-300);
             font-size: 1.25rem;
             cursor: pointer;
             padding: var(--spacing-sm);
             border-radius: var(--border-radius-sm);
             transition: var(--transition-fast);
         }
 
         .menu-toggle:hover {
             background: rgba(255, 255, 255, 0.05);
             color: var(--white-color);
         }
 
         .page-title {
             font-size: 1.5rem;
             font-weight: 600;
             color: var(--white-color);
         }
 
         .header-right {
             display: flex;
             align-items: center;
             gap: var(--spacing-md);
         }
 
         .header-action {
             background: none;
             border: none;
             color: var(--gray-300);
             font-size: 1.125rem;
             cursor: pointer;
             padding: var(--spacing-sm);
             border-radius: var(--border-radius-sm);
             transition: var(--transition-fast);
             position: relative;
         }
 
         .header-action:hover {
             background: rgba(255, 255, 255, 0.05);
             color: var(--white-color);
         }
 
         .notification-badge {
             position: absolute;
             top: 0;
             right: 0;
             background: var(--danger-color);
             color: var(--white-color);
             border-radius: 50%;
             width: 8px;
             height: 8px;
             font-size: 0.75rem;
         }
 
         /* Content Area */
         .content-area {
             padding: var(--spacing-xl);
             min-height: calc(100vh - var(--header-height));
         }
 
         /* Glassmorphism Cards */
         .glass-card {
             background: rgba(255, 255, 255, 0.03);
             backdrop-filter: blur(20px);
             border: 1px solid rgba(255, 255, 255, 0.1);
             border-radius: var(--border-radius-lg);
             box-shadow: var(--shadow-lg);
             padding: var(--spacing-xl);
             margin-bottom: var(--spacing-lg);
             position: relative;
             overflow: hidden;
             transition: var(--transition-normal);
         }
 
         .glass-card:hover {
             transform: translateY(-4px);
             box-shadow: var(--shadow-xl);
             border-color: rgba(255, 255, 255, 0.2);
         }
 
         .glass-card::before {
             content: '';
             position: absolute;
             top: 0;
             left: -100%;
             width: 100%;
             height: 100%;
             background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
             transition: var(--transition-slow);
         }
 
         .glass-card:hover::before {
             left: 100%;
         }

        /* Header Styles */
        .app-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .app-logo {
            font-size: 3.5rem;
            font-weight: 700;
            background: var(--secondary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .app-logo::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--secondary-gradient);
            border-radius: 2px;
        }

        .app-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 400;
            letter-spacing: 0.5px;
        }

                 /* Form Styles */
         .form-section {
             background: rgba(255, 255, 255, 0.02);
             border-radius: var(--border-radius-lg);
             padding: var(--spacing-2xl);
             box-shadow: var(--shadow-lg);
             margin-bottom: var(--spacing-lg);
             border: 1px solid rgba(255, 255, 255, 0.1);
             backdrop-filter: blur(20px);
         }
 
         .form-label {
             font-weight: 600;
             color: var(--white-color);
             margin-bottom: var(--spacing-md);
             display: flex;
             align-items: center;
             gap: var(--spacing-sm);
             font-size: 0.95rem;
             text-transform: uppercase;
             letter-spacing: 0.5px;
         }
 
         .form-label i {
             color: var(--primary-color);
             font-size: 1rem;
             width: 20px;
             text-align: center;
         }
 
         .form-control {
             border: 1px solid rgba(255, 255, 255, 0.1);
             border-radius: var(--border-radius-md);
             padding: var(--spacing-md) var(--spacing-lg);
             font-size: 1rem;
             transition: all var(--transition-normal);
             background: rgba(255, 255, 255, 0.03);
             color: var(--white-color);
             backdrop-filter: blur(10px);
         }
 
         .form-control:focus {
             border-color: var(--primary-color);
             box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
             background: rgba(255, 255, 255, 0.05);
             transform: translateY(-2px);
             outline: none;
         }
 
         .form-control::placeholder {
             color: var(--gray-500);
         }

                 /* Button Styles */
         .btn-modern {
             padding: var(--spacing-md) var(--spacing-xl);
             border-radius: var(--border-radius-md);
             font-weight: 600;
             font-size: 0.95rem;
             border: none;
             transition: all var(--transition-normal);
             position: relative;
             overflow: hidden;
             cursor: pointer;
             display: inline-flex;
             align-items: center;
             gap: var(--spacing-sm);
             text-decoration: none;
             text-transform: uppercase;
             letter-spacing: 0.5px;
             backdrop-filter: blur(10px);
         }
 
         .btn-primary-modern {
             background: var(--primary-gradient);
             color: var(--white-color);
             box-shadow: var(--shadow-md);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }
 
         .btn-primary-modern:hover {
             transform: translateY(-3px);
             box-shadow: var(--shadow-xl);
             color: var(--white-color);
             border-color: rgba(255, 255, 255, 0.2);
         }
 
         .btn-success-modern {
             background: var(--success-gradient);
             color: var(--white-color);
             box-shadow: var(--shadow-md);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }
 
         .btn-success-modern:hover {
             transform: translateY(-3px);
             box-shadow: var(--shadow-xl);
             color: var(--white-color);
             border-color: rgba(255, 255, 255, 0.2);
         }
 
         .btn-outline-modern {
             background: transparent;
             border: 1px solid var(--primary-color);
             color: var(--primary-color);
             backdrop-filter: blur(10px);
         }
 
         .btn-outline-modern:hover {
             background: var(--primary-color);
             color: var(--white-color);
             transform: translateY(-2px);
             box-shadow: var(--shadow-md);
         }
 
         .btn-sm-modern {
             padding: var(--spacing-sm) var(--spacing-md);
             font-size: 0.875rem;
             border-radius: var(--border-radius-sm);
         }

                 /* Table Selection Styles */
         .tables-section {
             background: rgba(255, 255, 255, 0.02);
             border-radius: var(--border-radius-lg);
             padding: var(--spacing-2xl);
             box-shadow: var(--shadow-lg);
             margin-bottom: var(--spacing-lg);
             border: 1px solid rgba(255, 255, 255, 0.1);
             backdrop-filter: blur(20px);
         }
 
         .section-title {
             font-size: 1.75rem;
             font-weight: 700;
             color: var(--white-color);
             margin-bottom: var(--spacing-2xl);
             text-align: center;
             position: relative;
             text-transform: uppercase;
             letter-spacing: 1px;
         }
 
         .section-title::after {
             content: '';
             position: absolute;
             bottom: -12px;
             left: 50%;
             transform: translateX(-50%);
             width: 60px;
             height: 3px;
             background: var(--primary-gradient);
             border-radius: 2px;
         }
 
         .tables-grid {
             display: grid;
             grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
             gap: var(--spacing-lg);
             margin-top: var(--spacing-xl);
         }
 
         .table-card {
             background: rgba(255, 255, 255, 0.03);
             border: 1px solid rgba(255, 255, 255, 0.1);
             border-radius: var(--border-radius-lg);
             padding: var(--spacing-2xl);
             text-align: center;
             cursor: pointer;
             transition: all var(--transition-normal);
             position: relative;
             overflow: hidden;
             box-shadow: var(--shadow-md);
             backdrop-filter: blur(20px);
         }
 
         .table-card::before {
             content: '';
             position: absolute;
             top: 0;
             left: 0;
             width: 100%;
             height: 3px;
             background: var(--primary-gradient);
             transform: scaleX(0);
             transition: var(--transition-normal);
         }
 
         .table-card:hover {
             border-color: var(--primary-color);
             transform: translateY(-8px);
             box-shadow: var(--shadow-xl);
             background: rgba(255, 255, 255, 0.05);
         }
 
         .table-card:hover::before {
             transform: scaleX(1);
         }
 
         .table-card.selected {
             border-color: var(--success-color);
             background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(0, 242, 254, 0.1) 100%);
             transform: translateY(-8px);
             box-shadow: var(--shadow-xl);
         }
 
         .table-card.selected::before {
             background: var(--success-gradient);
             transform: scaleX(1);
         }
 
         .table-icon {
             font-size: 3.5rem;
             color: var(--primary-color);
             margin-bottom: var(--spacing-lg);
             transition: var(--transition-normal);
         }
 
         .table-card:hover .table-icon {
             transform: scale(1.1) rotate(5deg);
         }
 
         .table-name {
             font-size: 1.25rem;
             font-weight: 600;
             color: var(--white-color);
             margin-bottom: var(--spacing-md);
             text-transform: capitalize;
         }
 
         .table-type {
             font-size: 0.875rem;
             color: var(--gray-400);
             font-weight: 500;
             padding: var(--spacing-sm) var(--spacing-md);
             background: rgba(255, 255, 255, 0.05);
             border-radius: 20px;
             display: inline-block;
             border: 1px solid rgba(255, 255, 255, 0.1);
         }

        /* Loading Animation */
        .loading-container {
            text-align: center;
            padding: var(--spacing-2xl);
            background: rgba(255, 255, 255, 0.02);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
        }

        .spinner-modern {
            width: 80px;
            height: 80px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto var(--spacing-lg);
            box-shadow: var(--shadow-lg);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--white-color);
            margin-bottom: var(--spacing-sm);
        }

        .loading-subtext {
            color: var(--gray-400);
            font-size: 0.95rem;
        }

        /* Message Styles */
        .message-container {
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-md);
            margin: var(--spacing-lg) 0;
            border-left: 4px solid;
            animation: slideIn 0.5s ease;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .message-success {
            background: rgba(79, 172, 254, 0.1);
            border-color: var(--success-color);
            color: var(--white-color);
        }

        .message-error {
            background: rgba(250, 112, 154, 0.1);
            border-color: var(--danger-color);
            color: var(--white-color);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

                 /* Data Display Styles */
         .data-section {
             background: rgba(255, 255, 255, 0.02);
             border-radius: var(--border-radius-lg);
             padding: var(--spacing-2xl);
             box-shadow: var(--shadow-lg);
             margin-bottom: var(--spacing-lg);
             border: 1px solid rgba(255, 255, 255, 0.1);
             backdrop-filter: blur(20px);
         }
 
         .format-selection {
             text-align: center;
             margin-bottom: var(--spacing-xl);
         }
 
         .format-buttons {
             display: flex;
             justify-content: center;
             gap: var(--spacing-lg);
             flex-wrap: wrap;
         }
 
         .json-display {
             background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
             color: var(--gray-100);
             border-radius: var(--border-radius-lg);
             padding: var(--spacing-2xl);
             font-family: 'JetBrains Mono', 'Fira Code', 'Consolas', 'Monaco', monospace;
             max-height: 600px;
             overflow-y: auto;
             border: 1px solid rgba(255, 255, 255, 0.1);
             box-shadow: var(--shadow-xl);
             position: relative;
         }
 
         .json-display::before {
             content: 'JSON Data';
             position: absolute;
             top: var(--spacing-md);
             right: var(--spacing-md);
             background: var(--primary-gradient);
             color: var(--white-color);
             padding: var(--spacing-sm) var(--spacing-md);
             border-radius: var(--border-radius-sm);
             font-size: 0.75rem;
             font-weight: 600;
             text-transform: uppercase;
             letter-spacing: 0.5px;
         }
 
         .json-display pre {
             margin: 0;
             white-space: pre-wrap;
             word-wrap: break-word;
             font-size: 0.9rem;
             line-height: 1.6;
         }

                 /* Table Display Styles */
         .table-header {
             display: flex;
             justify-content: space-between;
             align-items: center;
             margin-bottom: var(--spacing-xl);
             padding-bottom: var(--spacing-lg);
             border-bottom: 1px solid rgba(255, 255, 255, 0.1);
         }
 
         .table-title {
             font-size: 1.5rem;
             font-weight: 600;
             color: var(--white-color);
         }
 
         .table-responsive {
             border-radius: var(--border-radius-lg);
             overflow: hidden;
             box-shadow: var(--shadow-xl);
             border: 1px solid rgba(255, 255, 255, 0.1);
             background: rgba(255, 255, 255, 0.02);
             backdrop-filter: blur(20px);
         }
 
         .table {
             margin: 0;
             background: transparent;
         }
 
         .table th {
             background: var(--primary-gradient);
             color: var(--white-color);
             border: none;
             font-weight: 600;
             padding: var(--spacing-lg);
             text-align: center;
             font-size: 0.9rem;
             text-transform: uppercase;
             letter-spacing: 0.5px;
         }
 
         .table td {
             padding: var(--spacing-md);
             vertical-align: middle;
             border-color: rgba(255, 255, 255, 0.05);
             background: rgba(255, 255, 255, 0.01);
         }
 
         .table tr:hover td {
             background: rgba(255, 255, 255, 0.03);
         }
 
                   .table input {
              border: 1px solid rgba(255, 255, 255, 0.1);
              border-radius: var(--border-radius-sm);
              padding: var(--spacing-sm) var(--spacing-md);
              width: 100%;
              transition: var(--transition-fast);
              background: rgba(255, 255, 255, 0.05);
              color: var(--white-color) !important;
              backdrop-filter: blur(10px);
          }
          
          .table input::placeholder {
              color: var(--gray-400);
          }
          
          .table input:focus {
              border-color: var(--primary-color);
              box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
              background: rgba(255, 255, 255, 0.08);
              color: var(--white-color) !important;
              outline: none;
          }
          
          /* Asegurar que el texto sea visible en todos los estados */
          .table input[type="text"],
          .table input[type="number"],
          .table input[type="email"],
          .table input[type="password"] {
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.05);
          }
          
          .table input[type="text"]:focus,
          .table input[type="number"]:focus,
          .table input[type="email"]:focus,
          .table input[type="password"]:focus {
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.08);
          }
          
          /* Estilos adicionales para inputs en modo edición */
          .table input.editing {
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.1);
              border-color: var(--primary-color);
          }
          
          /* Asegurar que el texto sea visible en inputs con valores */
          .table input:not([value=""]) {
              color: var(--white-color) !important;
          }
          
          /* Estilos específicos para inputs de tabla */
          .table-input {
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.05) !important;
          }
          
          .table-input:focus {
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.08) !important;
          }
          
          .table-input::placeholder {
              color: var(--gray-400) !important;
          }
          
          /* Override de Bootstrap si es necesario */
          .table .form-control {
              color: var(--white-color) !important;
          }
          
          /* Forzar color blanco en todos los inputs de tabla */
          .table input,
          .table input[type="text"],
          .table input[type="number"],
          .table input[type="email"],
          .table input[type="password"],
          .table .form-control,
          .table-input {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* Estilos para inputs con valores */
          .table input:not([value=""]),
          .table input[value]:not([value=""]),
          .table-input:not([value=""]),
          .table-input[value]:not([value=""]) {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* CSS adicional para forzar color blanco */
          .table input,
          .table-input {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* Override completo para inputs de tabla */
          .table input[style*="color"],
          .table-input[style*="color"] {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* Estilos específicos para inputs en modo edición activo */
          .table input:focus,
          .table input:active,
          .table input:focus-visible,
          .table-input:focus,
          .table-input:active,
          .table-input:focus-visible {
              color: #ffffff !important;
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.08) !important;
              border-color: var(--primary-color) !important;
          }
          
          /* Estilos para inputs cuando se está escribiendo */
          .table input:not([readonly]),
          .table-input:not([readonly]) {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* Override de cualquier estilo inline que pueda cambiar el color */
          .table input[style*="color: black"],
          .table input[style*="color: #000"],
          .table input[style*="color: #000000"],
          .table-input[style*="color: black"],
          .table-input[style*="color: #000"],
          .table-input[style*="color: #000000"] {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* Estilos para inputs cuando están siendo editados activamente */
          .table input:focus,
          .table input:focus-visible,
          .table-input:focus,
          .table-input:focus-visible {
              color: #ffffff !important;
              color: var(--white-color) !important;
              background: rgba(255, 255, 255, 0.08) !important;
              border-color: var(--primary-color) !important;
              outline: none !important;
          }
          
          /* Estilos para inputs cuando se está escribiendo */
          .table input:not([readonly]):focus,
          .table-input:not([readonly]):focus {
              color: #ffffff !important;
              color: var(--white-color) !important;
          }
          
          /* Override de estilos del navegador */
          .table input::-webkit-input-placeholder,
          .table-input::-webkit-input-placeholder {
              color: var(--gray-400) !important;
          }
          
          .table input:-moz-placeholder,
          .table-input:-moz-placeholder {
              color: var(--gray-400) !important;
          }
          
          .table input::-moz-placeholder,
          .table-input::-moz-placeholder {
              color: var(--gray-400) !important;
          }
          
          .table input:-ms-input-placeholder,
          .table-input:-ms-input-placeholder {
              color: var(--gray-400) !important;
          }
          
          /* CSS adicional para forzar color blanco en todos los casos */
          .table input,
          .table-input {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
          }
          
          /* Estilos para inputs cuando están activos */
          .table input:active,
          .table input:focus,
          .table input:focus-visible,
          .table-input:active,
          .table-input:focus,
          .table-input:focus-visible {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
          }
          
          /* CSS ULTRA AGRESIVO para forzar color blanco */
          .table input,
          .table-input,
          .table input[type="text"],
          .table input[type="number"],
          .table input[type="email"],
          .table input[type="password"],
          .table .form-control {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
              caret-color: #ffffff !important;
              caret-color: var(--white-color) !important;
          }
          
          /* Override de cualquier estilo del navegador */
          .table input:not([readonly]),
          .table-input:not([readonly]) {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
          }
          
          /* Estilos específicos para cuando se está escribiendo */
          .table input:focus,
          .table-input:focus,
          .table input:focus-visible,
          .table-input:focus-visible {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
              caret-color: #ffffff !important;
              caret-color: var(--white-color) !important;
          }
          
          /* CSS ULTRA AGRESIVO - Override de cualquier cosa */
          .table input,
          .table-input,
          .table input[type="text"],
          .table input[type="number"],
          .table input[type="email"],
          .table input[type="password"],
          .table .form-control,
          .table input:not([readonly]),
          .table-input:not([readonly]),
          .table input:focus,
          .table-input:focus,
          .table input:active,
          .table-input:active,
          .table input:hover,
          .table-input:hover {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
              caret-color: #ffffff !important;
              caret-color: var(--white-color) !important;
          }
          
          /* Override de estilos inline específicos */
          .table input[style*="color"],
          .table-input[style*="color"] {
              color: #ffffff !important;
              color: var(--white-color) !important;
              -webkit-text-fill-color: #ffffff !important;
              -webkit-text-fill-color: var(--white-color) !important;
          }
          
          /* Override de estilos del navegador */
          .table input::-webkit-input-placeholder,
          .table-input::-webkit-input-placeholder {
              color: var(--gray-400) !important;
          }
          
          .table input:-moz-placeholder,
          .table-input:-moz-placeholder {
              color: var(--gray-400) !important;
          }
          
          .table input::-moz-placeholder,
          .table-input::-moz-placeholder {
              color: var(--gray-400) !important;
          }
          
          .table input:-ms-input-placeholder,
          .table-input:-ms-input-placeholder {
              color: var(--gray-400) !important;
          }
 
         
 
         .action-buttons {
             display: flex;
             gap: var(--spacing-sm);
             justify-content: center;
         }
 
         .btn-save {
             background: var(--success-gradient);
             color: var(--white-color);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }
 
         .btn-delete {
             background: var(--danger-gradient);
             color: var(--white-color);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }
 
         .btn-insert {
             background: var(--warning-gradient);
             color: var(--white-color);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }
 
         .btn-cancel {
             background: var(--dark-gradient);
             color: var(--white-color);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }

                 /* Navigation Styles */
         .navigation-section {
             text-align: center;
             margin-top: var(--spacing-xl);
         }
 
         /* Responsive Design */
         @media (max-width: 1200px) {
             .sidebar {
                 transform: translateX(-100%);
             }
             
             .sidebar.open {
                 transform: translateX(0);
             }
             
             .main-content {
                 margin-left: 0;
             }
         }
 
         @media (max-width: 768px) {
             .glass-card {
                 padding: var(--spacing-lg);
                 margin-bottom: var(--spacing-md);
             }
 
             .form-section, .tables-section, .data-section {
                 padding: var(--spacing-lg);
             }
 
             .tables-grid {
                 grid-template-columns: 1fr;
                 gap: var(--spacing-md);
             }
 
             .format-buttons {
                 flex-direction: column;
                 align-items: center;
                 gap: var(--spacing-md);
             }
 
             .table-header {
                 flex-direction: column;
                 gap: var(--spacing-md);
                 text-align: center;
             }
 
             .content-area {
                 padding: var(--spacing-md);
             }
 
             .top-header {
                 padding: 0 var(--spacing-md);
             }
         }
 
         @media (max-width: 480px) {
             .sidebar {
                 width: 100%;
             }
             
             .glass-card {
                 padding: var(--spacing-md);
             }
             
             .btn-modern {
                 padding: var(--spacing-sm) var(--spacing-md);
                 font-size: 0.875rem;
             }
         }

                 /* Animations */
         .fade-in {
             animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
         }
 
         @keyframes fadeIn {
             from { 
                 opacity: 0; 
                 transform: translateY(30px); 
             }
             to { 
                 opacity: 1; 
                 transform: translateY(0); 
             }
         }
 
         .scale-in {
             animation: scaleIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
         }
 
         @keyframes scaleIn {
             from { 
                 opacity: 0; 
                 transform: scale(0.9) translateY(20px); 
             }
             to { 
                 opacity: 1; 
                 transform: scale(1) translateY(0); 
             }
         }
 
         .slide-in-left {
             animation: slideInLeft 0.5s cubic-bezier(0.4, 0, 0.2, 1);
         }
 
         @keyframes slideInLeft {
             from { 
                 opacity: 0; 
                 transform: translateX(-30px); 
             }
             to { 
                 opacity: 1; 
                 transform: translateX(0); 
             }
         }
 
         .bounce-in {
             animation: bounceIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
         }
 
         @keyframes bounceIn {
             0% { 
                 opacity: 0; 
                 transform: scale(0.3); 
             }
             50% { 
                 transform: scale(1.05); 
             }
             70% { 
                 transform: scale(0.9); 
             }
             100% { 
                 opacity: 1; 
                 transform: scale(1); 
             }
         }
 
         /* Custom Scrollbar */
         ::-webkit-scrollbar {
             width: 10px;
         }
 
         ::-webkit-scrollbar-track {
             background: rgba(255, 255, 255, 0.05);
             border-radius: 5px;
         }
 
         ::-webkit-scrollbar-thumb {
             background: var(--primary-gradient);
             border-radius: 5px;
             border: 2px solid transparent;
             background-clip: content-box;
         }
 
         ::-webkit-scrollbar-thumb:hover {
             background: var(--secondary-gradient);
             background-clip: content-box;
         }
 
         /* Additional Utility Classes */
         .text-gradient {
             background: var(--primary-gradient);
             -webkit-background-clip: text;
             -webkit-text-fill-color: transparent;
             background-clip: text;
         }
 
         .border-gradient {
             border: 2px solid transparent;
             background: linear-gradient(var(--dark-color), var(--dark-color)) padding-box,
                         var(--primary-gradient) border-box;
         }
 
         .glass-effect {
             background: rgba(255, 255, 255, 0.05);
             backdrop-filter: blur(20px);
             border: 1px solid rgba(255, 255, 255, 0.1);
         }
    </style>
</head>
 <body>
     <!-- Dashboard Container -->
     <div class="dashboard-container">
         <!-- Sidebar -->
         <div class="sidebar slide-in-left" id="sidebar">
             <div class="sidebar-header">
                 <div class="sidebar-logo">
                     <i class="fas fa-database me-2"></i>DBViewer Pro
                 </div>
                 <div class="sidebar-subtitle">Dashboard Profesional</div>
             </div>
             
             <nav class="sidebar-nav">
                 <div class="nav-item active" data-section="connection">
                     <i class="fas fa-plug"></i>
                     <span>Conexión</span>
                 </div>
                 <div class="nav-item" data-section="tables">
                     <i class="fas fa-table"></i>
                     <span>Tablas</span>
                 </div>
                 <div class="nav-item" data-section="data">
                     <i class="fas fa-chart-bar"></i>
                     <span>Datos</span>
                 </div>
                 <div class="nav-item" data-section="settings">
                     <i class="fas fa-cog"></i>
                     <span>Configuración</span>
                 </div>
             </nav>
         </div>
 
         <!-- Main Content -->
         <div class="main-content">
             <!-- Top Header -->
             <header class="top-header">
                 <div class="header-left">
                     <button class="menu-toggle" id="menuToggle">
                         <i class="fas fa-bars"></i>
                     </button>
                     <h1 class="page-title" id="pageTitle">Conexión a Base de Datos</h1>
                 </div>
                 
                 <div class="header-right">
                     <button class="header-action" title="Notificaciones">
                         <i class="fas fa-bell"></i>
                         <span class="notification-badge"></span>
                     </button>
                     <button class="header-action" title="Perfil de Usuario">
                         <i class="fas fa-user-circle"></i>
                     </button>
                 </div>
             </header>
 
             <!-- Content Area -->
             <main class="content-area">
                 <!-- Connection Form -->
                 <div id="connectionForm" class="glass-card fade-in">
                     <div class="section-title text-center mb-4">
                         <i class="fas fa-plug me-3"></i>Conexión a Base de Datos
                     </div>
                     
                     <form id="dbForm">
                         <div class="row g-4">
                             <div class="col-md-6">
                                 <label for="host" class="form-label">
                                     <i class="fas fa-server"></i>IP del Servidor
                                 </label>
                                 <input type="text" class="form-control" id="host" name="host" value="localhost" required>
                             </div>
                             <div class="col-md-6">
                                 <label for="port" class="form-label">
                                     <i class="fas fa-network-wired"></i>Puerto
                                 </label>
                                 <input type="number" class="form-control" id="port" name="port" value="5432" required>
                             </div>
                             <div class="col-md-6">
                                 <label for="username" class="form-label">
                                     <i class="fas fa-user"></i>Usuario
                                 </label>
                                 <input type="text" class="form-control" id="username" name="username" required>
                             </div>
                             <div class="col-md-6">
                                 <label for="password" class="form-label">
                                     <i class="fas fa-lock"></i>Contraseña
                                 </label>
                                 <input type="password" class="form-control" id="password" name="password" required>
                             </div>
                             <div class="col-12">
                                 <label for="database" class="form-label">
                                     <i class="fas fa-database"></i>Nombre de la Base de Datos
                                 </label>
                                 <input type="text" class="form-control" id="database" name="database" required>
                             </div>
                         </div>
 
                                                   <div class="text-center mt-5">
                              <button type="submit" class="btn-modern btn-primary-modern">
                                  <i class="fas fa-plug"></i>Conectar a la Base de Datos
                              </button>
                              <button type="button" class="btn-modern btn-outline-modern ms-3" onclick="clearSavedConnectionData()" title="Limpiar datos guardados">
                                  <i class="fas fa-trash"></i>Limpiar Datos
                              </button>
                          </div>
                     </form>
                 </div>
 
                 <!-- Table Selection -->
                 <div id="tableSelection" class="glass-card" style="display: none;">
                     <h3 class="section-title">
                         <i class="fas fa-table me-2"></i>Selecciona una Tabla para Visualizar
                     </h3>
                     <div id="tablesList" class="tables-grid"></div>
                 </div>
 
                 <!-- Loading -->
                 <div id="loading" class="glass-card" style="display: none;">
                     <div class="spinner-modern"></div>
                     <h4 class="loading-text">Conectando a la base de datos...</h4>
                     <p class="loading-subtext">Por favor espera mientras establecemos la conexión</p>
                 </div>
 
                 <!-- Messages -->
                 <div id="errorMessage" class="message-container message-error" style="display: none;"></div>
                 <div id="successMessage" class="message-container message-success" style="display: none;"></div>
 
                 <!-- Format Selection -->
                 <div id="formatSelection" class="glass-card" style="display: none;">
                     <div class="format-selection">
                         <h3 class="section-title">Selecciona el formato de visualización</h3>
                         <div class="format-buttons">
                             <button type="button" class="btn-modern btn-outline-modern" onclick="showData('json')">
                                 <i class="fas fa-code"></i>Formato JSON
                             </button>
                             <button type="button" class="btn-modern btn-success-modern" onclick="showData('table')">
                                 <i class="fas fa-table"></i>Tabla Excel
                             </button>
                         </div>
                     </div>
                 </div>
 
                 <!-- Data Display -->
                 <div id="jsonDisplay" class="glass-card" style="display: none;"></div>
                 
                 <div id="tableDisplay" class="glass-card" style="display: none;">
                     <div class="table-header">
                         <h4 class="table-title">Datos de la Tabla: <span id="currentTableName" class="text-gradient"></span></h4>
                         <button type="button" class="btn-modern btn-success-modern" onclick="addNewRow()">
                             <i class="fas fa-plus"></i>Nueva Fila
                         </button>
                     </div>
                     <div id="tableContent"></div>
                 </div>
 
                 <!-- Navigation -->
                 <div id="backToTables" class="navigation-section" style="display: none;">
                     <button type="button" class="btn-modern btn-outline-modern" onclick="backToTableSelection()">
                         <i class="fas fa-arrow-left"></i>Volver a Seleccionar Tabla
                     </button>
                 </div>
             </main>
         </div>
     </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Modern JavaScript with Enhanced Features -->
    <script>
                 // Global Variables
         let dbData = null;
         let tableStructure = null;
         let availableTables = null;
         let selectedTable = null;
         let connectionData = null;
         
         // Datos de conexión guardados
         const CONNECTION_STORAGE_KEY = 'dbviewer_connection_data';

                 // Enhanced Event Listeners
         document.addEventListener('DOMContentLoaded', function() {
             const form = document.getElementById('dbForm');
             if (form) {
                 form.addEventListener('submit', function(e) {
                     e.preventDefault();
                     connectToDatabase();
                 });
             }
 
             // Sidebar Navigation
             setupSidebarNavigation();
             
             // Mobile Menu Toggle
             setupMobileMenu();
             
             // Cargar datos de conexión guardados
             loadSavedConnectionData();
             
             // Add smooth scrolling
             document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                 anchor.addEventListener('click', function (e) {
                     e.preventDefault();
                     document.querySelector(this.getAttribute('href')).scrollIntoView({
                         behavior: 'smooth'
                     });
                 });
             });
         });
 
         // Sidebar Navigation Setup
         function setupSidebarNavigation() {
             const navItems = document.querySelectorAll('.nav-item');
             
             navItems.forEach(item => {
                 item.addEventListener('click', function() {
                     // Remove active class from all items
                     navItems.forEach(nav => nav.classList.remove('active'));
                     
                     // Add active class to clicked item
                     this.classList.add('active');
                     
                     // Update page title
                     const section = this.dataset.section;
                     updatePageTitle(section);
                     
                     // Show corresponding section
                     showSectionByNav(section);
                 });
             });
         }
 
         // Mobile Menu Setup
         function setupMobileMenu() {
             const menuToggle = document.getElementById('menuToggle');
             const sidebar = document.getElementById('sidebar');
             
             if (menuToggle && sidebar) {
                 menuToggle.addEventListener('click', function() {
                     sidebar.classList.toggle('open');
                 });
             }
         }
 
         // Update Page Title
         function updatePageTitle(section) {
             const pageTitle = document.getElementById('pageTitle');
             const titles = {
                 'connection': 'Conexión a Base de Datos',
                 'tables': 'Selección de Tablas',
                 'data': 'Visualización de Datos',
                 'settings': 'Configuración'
             };
             
             if (pageTitle && titles[section]) {
                 pageTitle.textContent = titles[section];
             }
         }
 
         // Show Section by Navigation
         function showSectionByNav(section) {
             // Hide all sections first
             hideAllSections();
             
             // Show corresponding section
             switch(section) {
                 case 'connection':
                     showSection('connectionForm');
                     break;
                 case 'tables':
                     if (availableTables) {
                         showSection('tableSelection');
                     }
                     break;
                 case 'data':
                     if (dbData) {
                         showSection('formatSelection');
                     }
                     break;
                 case 'settings':
                     // TODO: Implement settings section
                     break;
             }
         }

                 // Enhanced Database Connection
         async function connectToDatabase() {
             const formData = new FormData(document.getElementById('dbForm'));
             const data = Object.fromEntries(formData.entries());
 
             // Show loading state
             showLoading();
             hideAllSections();
 
             try {
                 const response = await fetch('db_connect.php', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                     },
                     body: JSON.stringify({
                         action: 'connect',
                         ...data
                     })
                 });
 
                 const result = await response.json();
                 hideLoading();
 
                 if (result.success) {
                     connectionData = data;
                     availableTables = result.tables;
                     
                     // Guardar datos de conexión exitosa
                     saveConnectionData(data);
                     
                     showSuccess('Conexión exitosa a la base de datos');
                     
                     // Update navigation to tables section
                     updateNavigationToSection('tables');
                     showTableSelection();
                 } else {
                     showError(result.message);
                     showSection('connectionForm');
                 }
             } catch (error) {
                 hideLoading();
                 showError('Error de conexión: ' + error.message);
                 showSection('connectionForm');
             }
         }
 
         // Update Navigation to Specific Section
         function updateNavigationToSection(section) {
             const navItems = document.querySelectorAll('.nav-item');
             navItems.forEach(nav => nav.classList.remove('active'));
             
             const targetNav = document.querySelector(`[data-section="${section}"]`);
             if (targetNav) {
                 targetNav.classList.add('active');
                 updatePageTitle(section);
             }
         }

        // Enhanced Table Selection Display
        function showTableSelection() {
            hideSection('connectionForm');
            showSection('tableSelection');
            
            const tablesList = document.getElementById('tablesList');
            tablesList.innerHTML = '';
            
            availableTables.forEach(table => {
                const tableCard = createTableCard(table);
                tablesList.appendChild(tableCard);
            });

            // Add animation
            setTimeout(() => {
                document.querySelectorAll('.table-card').forEach((card, index) => {
                    card.style.animationDelay = `${index * 0.1}s`;
                    card.classList.add('scale-in');
                });
            }, 100);
        }

        // Create Enhanced Table Card
        function createTableCard(table) {
            const tableCard = document.createElement('div');
            tableCard.className = 'table-card';
            tableCard.onclick = () => selectTable(table);
            
            tableCard.innerHTML = `
                <div class="table-icon">
                    <i class="fas fa-${table.table_type === 'VIEW' ? 'eye' : 'table'}"></i>
                </div>
                <h6 class="table-name">${table.table_name}</h6>
                <span class="table-type">${table.display_type || table.table_type}</span>
            `;
            
            return tableCard;
        }

                 // Enhanced Table Selection
         function selectTable(table) {
             selectedTable = table.table_name;
             
             // Remove previous selection
             document.querySelectorAll('.table-card').forEach(card => {
                 card.classList.remove('selected');
             });
             
             // Mark as selected
             event.currentTarget.classList.add('selected');
             
             // Ir directo a cargar los datos de la tabla
             setTimeout(() => {
                 loadTableData();
             }, 300);
         }

                 // Enhanced Table Data Loading
         async function loadTableData() {
             if (!selectedTable) {
                 showError('Por favor selecciona una tabla');
                 return;
             }
 
             showLoading();
             hideSection('tableSelection');
 
             try {
                 const response = await fetch('db_connect.php', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                     },
                     body: JSON.stringify({
                         action: 'getTableData',
                         table: selectedTable,
                         ...connectionData
                     })
                 });
 
                 const result = await response.json();
                 hideLoading();
 
                 if (result.success) {
                     dbData = result.data;
                     tableStructure = result.structure;
                     
                     // Update navigation to data section
                     updateNavigationToSection('data');
                     
                     showSection('formatSelection');
                     showSection('backToTables');
                 } else {
                     showError(result.message);
                     showSection('tableSelection');
                 }
             } catch (error) {
                 hideLoading();
                 showError('Error al cargar datos: ' + error.message);
                 showSection('tableSelection');
             }
         }

        // Enhanced Navigation
        function backToTableSelection() {
            hideAllDataSections();
            showSection('tableSelection');
            
            // Clear data
            dbData = null;
            tableStructure = null;
            selectedTable = null;
        }

        // Enhanced Data Display
        function showData(format) {
            if (format === 'json') {
                showSection('jsonDisplay');
                hideSection('tableDisplay');
                document.getElementById('jsonDisplay').innerHTML = '<div class="json-display"><pre>' + JSON.stringify(dbData, null, 2) + '</pre></div>';
            } else if (format === 'table') {
                hideSection('jsonDisplay');
                showSection('tableDisplay');
                document.getElementById('currentTableName').textContent = selectedTable;
                renderTable();
            }
        }

                 // Enhanced Table Rendering
         function renderTable() {
             if (!dbData || !tableStructure) return;
 
             let tableHTML = '<div class="table-responsive"><table class="table table-striped table-hover">';
             
             // Header
             tableHTML += '<thead><tr>';
             tableStructure.forEach(column => {
                 tableHTML += `<th>${column.column_name}</th>`;
             });
             tableHTML += '<th>Acciones</th></tr></thead>';
             
             // Body
             tableHTML += '<tbody>';
             dbData.forEach((row, rowIndex) => {
                 tableHTML += `<tr data-row="${rowIndex}">`;
                 tableStructure.forEach(column => {
                     const value = row[column.column_name] || '';
                     tableHTML += `<td><input type="text" class="form-control table-input" value="${value}" data-column="${column.column_name}" style="color: var(--white-color) !important;"></td>`;
                 });
                 tableHTML += `<td class="action-buttons">
                     <button class="btn-sm-modern btn-save" onclick="updateRow(${rowIndex})" title="Guardar">
                         <i class="fas fa-save"></i>
                     </button>
                     <button class="btn-sm-modern btn-delete" onclick="deleteRow(${rowIndex})" title="Eliminar">
                         <i class="fas fa-trash"></i>
                     </button>
                 </td></tr>`;
             });
             tableHTML += '</tbody></table></div>';
             
             document.getElementById('tableContent').innerHTML = tableHTML;
             
             // Agregar event listeners para mantener el color blanco
             setupTableInputs();
         }

                 // Enhanced Row Management
         function addNewRow() {
             const tbody = document.querySelector('#tableContent tbody');
             const newRowIndex = dbData.length;
             
             let newRowHTML = `<tr class="new-row" data-row="${newRowIndex}">`;
             tableStructure.forEach(column => {
                 newRowHTML += `<td><input type="text" class="form-control table-input" value="" data-column="${column.column_name}" style="color: var(--white-color) !important;"></td>`;
             });
             newRowHTML += `<td class="action-buttons">
                 <button class="btn-sm-modern btn-insert" onclick="insertRow(${newRowIndex})" title="Insertar">
                     <i class="fas fa-plus"></i>
                 </button>
                 <button class="btn-sm-modern btn-cancel" onclick="cancelNewRow(this)" title="Cancelar">
                     <i class="fas fa-times"></i>
                 </button>
             </td></tr>`;
             
             tbody.insertAdjacentHTML('beforeend', newRowHTML);
             
             // Add animation
             const newRow = tbody.lastElementChild;
             newRow.classList.add('scale-in');
             
             // Setup inputs for the new row
             setupTableInputs();
         }

        function cancelNewRow(button) {
            const row = button.closest('tr');
            row.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => row.remove(), 300);
        }

        // Enhanced CRUD Operations
        async function updateRow(rowIndex) {
            const row = document.querySelector(`tr[data-row="${rowIndex}"]`);
            if (!row) {
                showError('No se pudo encontrar la fila para actualizar');
                return;
            }
            
            const inputs = row.querySelectorAll('input[data-column]');
            const updateData = {};
            
            inputs.forEach(input => {
                updateData[input.dataset.column] = input.value;
            });

            try {
                const response = await fetch('db_operations.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'update',
                        rowIndex: rowIndex,
                        data: updateData,
                        table: selectedTable,
                        formData: connectionData
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    showSuccess('Fila actualizada correctamente');
                    dbData[rowIndex] = updateData;
                } else {
                    showError('Error al actualizar: ' + result.message);
                }
            } catch (error) {
                showError('Error de conexión: ' + error.message);
            }
        }

        async function deleteRow(rowIndex) {
            if (!confirm('¿Estás seguro de que quieres eliminar esta fila?')) return;

            try {
                const response = await fetch('db_operations.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        rowIndex: rowIndex,
                        table: selectedTable,
                        formData: connectionData
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    showSuccess('Fila eliminada correctamente');
                    dbData.splice(rowIndex, 1);
                    renderTable();
                } else {
                    showError('Error al eliminar: ' + result.message);
                }
            } catch (error) {
                showError('Error de conexión: ' + error.message);
            }
        }

        async function insertRow(rowIndex) {
            const row = document.querySelector(`tr[data-row="${rowIndex}"]`);
            if (!row) {
                showError('No se pudo encontrar la fila para insertar');
                return;
            }
            
            const inputs = row.querySelectorAll('input[data-column]');
            const insertData = {};
            
            inputs.forEach(input => {
                insertData[input.dataset.column] = input.value;
            });

            try {
                const response = await fetch('db_operations.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'insert',
                        data: insertData,
                        table: selectedTable,
                        formData: connectionData
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    showSuccess('Fila insertada correctamente');
                    dbData.push(insertData);
                    renderTable();
                } else {
                    showError('Error al insertar: ' + result.message);
                }
            } catch (error) {
                showError('Error de conexión: ' + error.message);
            }
        }

        // Enhanced UI Management Functions
        function showLoading() {
            document.getElementById('loading').style.display = 'block';
        }

        function hideLoading() {
            document.getElementById('loading').style.display = 'none';
        }

        function showSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.style.display = 'block';
                section.classList.add('fade-in');
            }
        }

        function hideSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.style.display = 'none';
            }
        }

        function hideAllSections() {
            ['connectionForm', 'tableSelection', 'formatSelection', 'jsonDisplay', 'tableDisplay', 'backToTables'].forEach(id => {
                hideSection(id);
            });
        }

        function hideAllDataSections() {
            ['formatSelection', 'jsonDisplay', 'tableDisplay', 'backToTables'].forEach(id => {
                hideSection(id);
            });
        }

        function showSuccess(message) {
            const successDiv = document.getElementById('successMessage');
            successDiv.textContent = message;
            successDiv.style.display = 'block';
            successDiv.classList.add('fade-in');
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                successDiv.style.display = 'none';
            }, 5000);
        }

                 function showError(message) {
             const errorDiv = document.getElementById('errorMessage');
             errorDiv.textContent = message;
             errorDiv.style.display = 'block';
             errorDiv.classList.add('fade-in');
             
             // Auto-hide after 8 seconds
             setTimeout(() => {
                 errorDiv.style.display = 'none';
             }, 8000);
         }
         
         function showInfo(message) {
             const successDiv = document.getElementById('successMessage');
             successDiv.textContent = message;
             successDiv.style.display = 'block';
             successDiv.classList.add('fade-in');
             
             // Auto-hide after 4 seconds
             setTimeout(() => {
                 successDiv.style.display = 'none';
             }, 4000);
         }
         
         // Setup table inputs to maintain white text color
         function setupTableInputs() {
             const inputs = document.querySelectorAll('.table-input');
             inputs.forEach(input => {
                 // Función para forzar color blanco
                 const forceWhiteColor = (element) => {
                     // Método 1: setProperty con !important
                     element.style.setProperty('color', '#ffffff', 'important');
                     element.style.setProperty('color', 'var(--white-color)', 'important');
                     
                     // Método 2: setAttribute como respaldo
                     const currentStyle = element.getAttribute('style') || '';
                     if (!currentStyle.includes('color: #ffffff')) {
                         element.setAttribute('style', currentStyle + '; color: #ffffff !important; color: var(--white-color) !important;');
                     }
                     
                     // Método 3: CSS directo
                     element.style.color = '#ffffff';
                     element.style.color = 'var(--white-color)';
                     
                     // Método 4: -webkit-text-fill-color
                     element.style.webkitTextFillColor = '#ffffff';
                     element.style.webkitTextFillColor = 'var(--white-color)';
                     
                     // Método 5: caret-color
                     element.style.caretColor = '#ffffff';
                     element.style.caretColor = 'var(--white-color)';
                 };
                 
                 // Forzar color blanco inmediatamente
                 forceWhiteColor(input);
                 
                 // Event listeners para TODOS los eventos posibles
                 const events = [
                     'focus', 'blur', 'input', 'change', 'keydown', 'keyup', 'click', 
                     'mousedown', 'mouseup', 'select', 'selectstart', 'compositionstart',
                     'compositionend', 'beforeinput', 'input', 'keypress'
                 ];
                 
                 events.forEach(eventType => {
                     input.addEventListener(eventType, function() {
                         forceWhiteColor(this);
                     });
                 });
                 
                 // Event listener específico para cuando se está escribiendo
                 input.addEventListener('input', function() {
                     forceWhiteColor(this);
                     
                     // Usar requestAnimationFrame para asegurar que se aplique
                     requestAnimationFrame(() => {
                         forceWhiteColor(this);
                     });
                     
                     // También usar setTimeout como respaldo
                     setTimeout(() => {
                         forceWhiteColor(this);
                     }, 0);
                     
                     setTimeout(() => {
                         forceWhiteColor(this);
                     }, 10);
                 });
                 
                 // Event listener para cuando se hace click en el input
                 input.addEventListener('click', function() {
                     forceWhiteColor(this);
                     
                     // Forzar color después de un pequeño delay
                     setTimeout(() => {
                         forceWhiteColor(this);
                     }, 50);
                 });
                 
                 // Event listener para cuando se selecciona texto
                 input.addEventListener('select', function() {
                     forceWhiteColor(this);
                 });
                 
                 // Event listener para cuando se hace focus
                 input.addEventListener('focus', function() {
                     forceWhiteColor(this);
                     
                     // Forzar color continuamente mientras esté en focus
                     const focusInterval = setInterval(() => {
                         if (this === document.activeElement) {
                             forceWhiteColor(this);
                         } else {
                             clearInterval(focusInterval);
                         }
                     }, 100);
                 });
                 
                 // Event listener para cuando se pierde focus
                 input.addEventListener('blur', function() {
                     forceWhiteColor(this);
                 });
                 
                 // Observador de mutaciones para detectar cambios en el DOM
                 const observer = new MutationObserver((mutations) => {
                     mutations.forEach((mutation) => {
                         if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                             forceWhiteColor(input);
                         }
                     });
                 });
                 
                 observer.observe(input, {
                     attributes: true,
                     attributeFilter: ['style']
                 });
                 
                 // Intervalo de respaldo para forzar color cada 100ms
                 const colorInterval = setInterval(() => {
                     if (document.body.contains(input)) {
                         forceWhiteColor(input);
                     } else {
                         clearInterval(colorInterval);
                     }
                 }, 100);
             });
         }
         
         // Funciones para guardar y cargar datos de conexión
         function saveConnectionData(data) {
             try {
                 localStorage.setItem(CONNECTION_STORAGE_KEY, JSON.stringify(data));
                 console.log('Datos de conexión guardados en localStorage');
             } catch (error) {
                 console.error('Error al guardar datos de conexión:', error);
             }
         }
         
         function loadSavedConnectionData() {
             try {
                 const savedData = localStorage.getItem(CONNECTION_STORAGE_KEY);
                 if (savedData) {
                     const data = JSON.parse(savedData);
                     
                     // Llenar el formulario con los datos guardados
                     document.getElementById('host').value = data.host || 'localhost';
                     document.getElementById('port').value = data.port || '5432';
                     document.getElementById('username').value = data.username || '';
                     document.getElementById('password').value = data.password || '';
                     document.getElementById('database').value = data.database || '';
                     
                     console.log('Datos de conexión cargados desde localStorage');
                     
                     // Mostrar mensaje de datos cargados
                     showInfo('Datos de conexión anteriores cargados automáticamente');
                 }
             } catch (error) {
                 console.error('Error al cargar datos de conexión:', error);
             }
         }
         
         function clearSavedConnectionData() {
             try {
                 localStorage.removeItem(CONNECTION_STORAGE_KEY);
                 console.log('Datos de conexión eliminados del localStorage');
                 showSuccess('Datos de conexión eliminados');
             } catch (error) {
                 console.error('Error al eliminar datos de conexión:', error);
             }
         }

                 // Add CSS animation for fadeOut
         const style = document.createElement('style');
         style.textContent = `
             @keyframes fadeOut {
                 from { 
                     opacity: 1; 
                     transform: scale(1); 
                 }
                 to { 
                     opacity: 0; 
                     transform: scale(0.9); 
                 }
             }
             
             @keyframes pulse {
                 0%, 100% { 
                     transform: scale(1); 
                 }
                 50% { 
                     transform: scale(1.05); 
                 }
             }
             
             .pulse {
                 animation: pulse 2s infinite;
             }
         `;
         document.head.appendChild(style);
    </script>
</body>
</html>
