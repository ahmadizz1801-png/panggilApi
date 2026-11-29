<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Call API of Modul</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            background: black;
        }

        body {
            font-family: Arial, sans-serif;
            color: #4da6ff;
            max-width: 640px;
            margin: 40px auto;
            padding: 28px 24px;
            background-color: black;
            border-radius: 12px;
            box-shadow: 0 0 12px green;
        }

        h1 {
            margin: 0 0 20px;
            font-size: 26px;
            color: green;
            border-bottom: 3px solid blue;
            padding-bottom: 10px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"] {
            width: 100%;
            padding: 11px;
            border: 1px solid green;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 12px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: grey;
            box-shadow: 0 0 0 3px green;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background: green;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0a8a0a;
        }

        #result {
            margin-top: 20px;
            line-height: 1.6;
        }

        hr {
            border: 0;
            border-top: 1px solid #333;
        }
    </style>
</head>
<body>
    <h1>Semakan Ahli</h1>

    <form id="icForm">
        <label for="cari">Cari (Nama / No. KP):</label>
        <input type="text" id="cari" name="cari" required>
        <button type="submit">Cari</button>
    </form>

    <div id="result"></div>

    <script>
        document.getElementById('icForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const cari = document.getElementById('cari').value;

            fetch('http://localhost/practiceAmali3/endpoint.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'cari=' + encodeURIComponent(cari)
            })
            .then(response => response.json())
            .then(data => {
                const resultDiv = document.getElementById('result');
                resultDiv.innerHTML = '';

                if (data.status === 'success' && Array.isArray(data.data)) {
                    const total = data.data.length;
                    resultDiv.innerHTML += `<strong>Total found:</strong> ${total}<br><br>`;

                    if (total > 0) {
                        data.data.forEach(item => {
                            resultDiv.innerHTML += `
                                Nama Student: ${item.nama}<br>
                                No.KP: ${item.ic}<br>
                                No.NDP: ${item.ndp}<br>
                                Jantina: ${item.jantina}<br>
                                Bengkel: ${item.bengkel}<br>
                                <hr>`;
                        });
                    } else {
                        resultDiv.innerHTML += 'No matching data found.';
                    }
                } else {
                    resultDiv.textContent = 'No data found or error from API.';
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                document.getElementById('result').textContent = 'Failed to fetch data.';
            });
        });
    </script>
</body>
</html>