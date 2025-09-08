<!DOCTYPE html>
<html>
<head>
    <title>Google Drive Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .btn { padding: 10px 20px; margin: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .status { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .info { background: #d1ecf1; color: #0c5460; }
    </style>
</head>
<body>
    <h1>Google Drive Integration Test</h1>
    
    <div id="status"></div>
    
    <button class="btn" onclick="checkStatus()">Check Google Drive Status</button>
    <button class="btn" onclick="connectGoogleDrive()">Connect Google Drive</button>
    <button class="btn" onclick="testConnection()">Test Connection</button>
    <button class="btn" onclick="disconnectGoogleDrive()">Disconnect</button>
    
    <div style="margin-top: 20px;">
        <h3>Upload Test</h3>
        <input type="file" id="fileInput" multiple>
        <button class="btn" onclick="uploadFiles()">Upload to Google Drive</button>
    </div>

    <script>
        const API_BASE = '/api';
        let authToken = localStorage.getItem('auth_token');

        if (!authToken) {
            document.getElementById('status').innerHTML = '<div class="error">Please login first and set your auth token in localStorage as "auth_token"</div>';
        }

        async function apiCall(endpoint, options = {}) {
            const response = await fetch(API_BASE + endpoint, {
                ...options,
                headers: {
                    'Authorization': `Bearer ${authToken}`,
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    ...options.headers
                }
            });
            return response.json();
        }

        async function checkStatus() {
            try {
                const result = await apiCall('/google/status');
                const statusDiv = document.getElementById('status');
                statusDiv.innerHTML = `<div class="info">
                    Connected: ${result.connected ? 'Yes' : 'No'}<br>
                    Has Refresh Token: ${result.has_refresh_token ? 'Yes' : 'No'}
                </div>`;
            } catch (error) {
                document.getElementById('status').innerHTML = `<div class="error">Error: ${error.message}</div>`;
            }
        }

        async function connectGoogleDrive() {
            try {
                const result = await apiCall('/google/auth-url');
                window.open(result.auth_url, '_blank');
                document.getElementById('status').innerHTML = '<div class="info">Please complete authorization in the new window, then click "Save Tokens"</div>';
                
                setTimeout(() => {
                    const saveBtn = document.createElement('button');
                    saveBtn.className = 'btn';
                    saveBtn.textContent = 'Save Tokens';
                    saveBtn.onclick = saveTokens;
                    document.getElementById('status').appendChild(saveBtn);
                }, 2000);
            } catch (error) {
                document.getElementById('status').innerHTML = `<div class="error">Error: ${error.message}</div>`;
            }
        }

        async function saveTokens() {
            try {
                const result = await apiCall('/google/save-tokens', { method: 'POST' });
                document.getElementById('status').innerHTML = `<div class="success">${result.message}</div>`;
            } catch (error) {
                document.getElementById('status').innerHTML = `<div class="error">Error: ${error.message}</div>`;
            }
        }

        async function testConnection() {
            try {
                const result = await apiCall('/google/test');
                const statusClass = result.status === 'success' ? 'success' : 'error';
                document.getElementById('status').innerHTML = `<div class="${statusClass}">${result.message}</div>`;
            } catch (error) {
                document.getElementById('status').innerHTML = `<div class="error">Error: ${error.message}</div>`;
            }
        }

        async function disconnectGoogleDrive() {
            try {
                const result = await apiCall('/google/disconnect', { method: 'POST' });
                document.getElementById('status').innerHTML = `<div class="success">${result.message}</div>`;
            } catch (error) {
                document.getElementById('status').innerHTML = `<div class="error">Error: ${error.message}</div>`;
            }
        }

        async function uploadFiles() {
            const fileInput = document.getElementById('fileInput');
            if (!fileInput.files.length) {
                alert('Please select files first');
                return;
            }

            // You'll need a task ID for this test - create one first or use an existing one
            const taskId = prompt('Enter a task ID to upload files to:');
            if (!taskId) return;

            const formData = new FormData();
            for (let file of fileInput.files) {
                formData.append('documents[]', file);
            }

            try {
                const response = await fetch(`${API_BASE}/tasks/${taskId}/documents`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: formData
                });

                const result = await response.json();
                if (response.ok) {
                    document.getElementById('status').innerHTML = `<div class="success">Files uploaded successfully!</div>`;
                } else {
                    document.getElementById('status').innerHTML = `<div class="error">Upload failed: ${result.error || result.message}</div>`;
                }
            } catch (error) {
                document.getElementById('status').innerHTML = `<div class="error">Upload error: ${error.message}</div>`;
            }
        }

        // Check status on page load
        if (authToken) {
            checkStatus();
        }
    </script>
</body>
</html>