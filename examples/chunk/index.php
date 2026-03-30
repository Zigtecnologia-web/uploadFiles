<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chunk File Upload</title>
<style>
    /* Reset básico */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6cc1ff, #80ffdb);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .upload-container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        text-align: center;
        max-width: 500px;
        width: 100%;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    input[type="file"] {
        display: block;
        margin: 0 auto 20px auto;
        padding: 10px;
        border: 2px dashed #4CAF50;
        border-radius: 8px;
        background: #f9f9f9;
        cursor: pointer;
        transition: border-color 0.3s ease, background 0.3s ease;
    }

    input[type="file"]:hover {
        border-color: #45a049;
        background: #f0fff0;
    }

    button {
        background-color: #4CAF50;
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    button:hover {
        background-color: #45a049;
        transform: translateY(-2px);
    }

    #status {
        margin-top: 20px;
        font-size: 0.9rem;
        color: #555;
        text-align: left;
    }

    @media(max-width: 480px) {
        .upload-container {
            padding: 20px;
        }

        button {
            width: 100%;
        }

        input[type="file"] {
            width: 100%;
        }
    }
</style>
</head>
<body>
<div class="upload-container">
    <h2>Chunk File Upload</h2>

    <form id="formUpload" action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" id="arquivo" name="arquivo" />
        <button type="submit">Upload</button>
    </form>

    <div id="status"></div>
</div>

<script>
document.getElementById('formUpload').addEventListener('submit', async function(e) {
    e.preventDefault();

    const fileInput = document.getElementById('arquivo');
    const file = fileInput.files[0];

    if (!file) {
        alert('Please select a file!');
        return;
    }

    const chunkSize = 10 * 1024 * 1024; // 10MB
    const totalChunks = Math.ceil(file.size / chunkSize);
    const uploadId = Date.now() + '-' + Math.random().toString(16).slice(2);

    const statusDiv = document.getElementById('status');
    statusDiv.innerHTML = `<div style="margin-bottom:10px;">Iniciando upload de <strong>${file.name}</strong> (${totalChunks} chunks)...</div>`;

    for (let index = 0; index < totalChunks; index++) {
        const start = index * chunkSize;
        const end = Math.min(start + chunkSize, file.size);
        const chunk = file.slice(start, end);

        const formData = new FormData();
        formData.append('file', chunk);
        formData.append('uploadId', uploadId);
        formData.append('index', index);
        formData.append('total', totalChunks);
        formData.append('filename', file.name);

        try {
            const response = await fetch('upload.php', { method: 'POST', body: formData });
            const text = await response.text();
            let result;
            try { result = JSON.parse(text); } catch { throw new Error('Resposta inválida'); }

            if (!response.ok || result.error) throw new Error(result.error || 'Erro no servidor');

            const msg = document.createElement('div');
            msg.style.padding = '6px 10px';
            msg.style.marginBottom = '4px';
            msg.style.borderRadius = '6px';
            msg.style.backgroundColor = '#e0f7e9';
            msg.style.color = '#2e7d32';
            msg.style.transition = 'all 0.3s ease';
            msg.textContent = `Chunk ${index + 1} de ${totalChunks} enviado ✅`;
            statusDiv.appendChild(msg);
            statusDiv.scrollTop = statusDiv.scrollHeight;

        } catch (error) {
            const msg = document.createElement('div');
            msg.style.padding = '6px 10px';
            msg.style.marginBottom = '4px';
            msg.style.borderRadius = '6px';
            msg.style.backgroundColor = '#ffe0e0';
            msg.style.color = '#c62828';
            msg.style.transition = 'all 0.3s ease';
            msg.textContent = `Erro no chunk ${index + 1} ❌`;
            statusDiv.appendChild(msg);
            statusDiv.scrollTop = statusDiv.scrollHeight;
            break;
        }
    }

    const finalMsg = document.createElement('div');
    finalMsg.style.padding = '8px 12px';
    finalMsg.style.marginTop = '10px';
    finalMsg.style.borderRadius = '6px';
    finalMsg.style.backgroundColor = '#d1f4ff';
    finalMsg.style.color = '#0277bd';
    finalMsg.style.fontWeight = 'bold';
    finalMsg.textContent = `Upload finalizado! 🎉`;
    statusDiv.appendChild(finalMsg);
    statusDiv.scrollTop = statusDiv.scrollHeight;
});
</script>
</body>
</html>