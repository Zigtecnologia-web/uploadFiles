<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File Upload</title>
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
        max-width: 400px;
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

    p {
        margin-top: 15px;
        color: #555;
        font-size: 0.9rem;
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
    <h2>Upload Your File</h2>
    <form id="formUpload" action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="arquivo" id="arquivo" />
        <button type="submit">Upload</button>
    </form>
    <p>Choose a file to upload safely and efficiently.</p>
    <div id="status"></div>
</div>

<script>
document.getElementById('formUpload').addEventListener('submit', async function(e) {
    e.preventDefault();

    const fileInput = document.getElementById('arquivo');
    const file = fileInput.files[0];
    const statusDiv = document.getElementById('status');
    statusDiv.innerHTML = '';

    if (!file) {
        statusDiv.innerHTML = '<span style="color:red;">Please select a file!</span>';
        return;
    }

    const msg = document.createElement('div');
    msg.textContent = `Uploading ${file.name}...`;
    msg.style.marginBottom = '10px';
    msg.style.fontWeight = '500';
    statusDiv.appendChild(msg);

    try {
        const formData = new FormData();
        formData.append('arquivo', file);

        const response = await fetch('upload.php', {
            method: 'POST',
            body: formData
        });

        const text = await response.text();

        // Cria link para download
        const link = document.createElement('a');
        link.href = text;
        link.textContent = `File uploaded: ${file.name}`;
        link.target = '_blank';
        link.style.display = 'inline-block';
        link.style.marginTop = '10px';
        link.style.padding = '8px 12px';
        link.style.backgroundColor = '#d1f4ff';
        link.style.color = '#0277bd';
        link.style.borderRadius = '6px';
        link.style.textDecoration = 'none';
        link.style.fontWeight = 'bold';
        link.style.transition = '0.2s';
        link.onmouseover = () => link.style.backgroundColor = '#b3e5fc';
        link.onmouseout = () => link.style.backgroundColor = '#d1f4ff';

        msg.textContent = '';
        statusDiv.appendChild(link);

    } catch (error) {
        msg.textContent = `Error uploading file: ${error.message}`;
        msg.style.color = 'red';
    }
});
</script>
</body>
</html>