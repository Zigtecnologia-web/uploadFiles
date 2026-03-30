<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File Upload</title>
<style>
    /* Basic reset */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg,rgb(149, 170, 185), #80ffdb);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        max-width: 500px;
        width: 100%;
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    a {
        display: inline-block;
        text-decoration: none;
        color: #fff;
        background-color: #4CAF50;
        padding: 12px 20px;
        border-radius: 8px;
        margin: 10px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    a:hover {
        background-color: #45a049;
        transform: translateY(-2px);
    }

    p {
        margin-top: 15px;
        color: #555;
        font-size: 0.9rem;
    }

    @media(max-width: 480px) {
        .container {
            padding: 20px;
        }

        a {
            width: 100%;
            margin: 8px 0;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <h2>File Upload in PHP</h2>
        <a href="examples/normal/index.php">Normal Upload Example</a>
        <a href="examples/chunk/index.php">Chunk Upload Example</a>
        <p>Select an option to upload your files safely and efficiently.</p>
    </div>
</body>
</html>