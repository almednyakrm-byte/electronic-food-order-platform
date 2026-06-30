<?php
// login.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #0f172a, #1a1d23);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        
        .glassmorphic {
            background: linear-gradient(180deg, #ffffff44, #ffffff44);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, #ffffff44, #ffffff44);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            z-index: -1;
        }
        
        .gradient {
            background: linear-gradient(90deg, #0f172a, #1a1d23);
            padding: 10px;
            border-radius: 10px;
        }
        
        .gradient::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #0f172a, #1a1d23);
            padding: 10px;
            border-radius: 10px;
            z-index: -1;
        }
        
        .gradient2 {
            background: linear-gradient(90deg, #0f172a, #1a1d23);
            padding: 10px;
            border-radius: 10px;
        }
        
        .gradient2::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #0f172a, #1a1d23);
            padding: 10px;
            border-radius: 10px;
            z-index: -1;
        }
        
        .text-gradient {
            background: linear-gradient(to right, #0f172a, #1a1d23);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .text-gradient2 {
            background: linear-gradient(to right, #0f172a, #1a1d23);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-900 h-screen flex justify-center items-center">
    <div class="glassmorphic w-96 p-10 bg-white rounded-lg shadow-lg">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-emerald-600">Login</h1>
        </div>
        <form id="login-form">
            <div class="mb-6">
                <label for="username" class="block mb-2 text-sm text-gray-600">Username</label>
                <input type="text" id="username" name="username" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                <div id="username-error" class="text-red-500 hidden"></div>
            </div>
            <div class="mb-6">
                <label for="password" class="block mb-2 text-sm text-gray-600">Password</label>
                <input type="password" id="password" name="password" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" placeholder="Password">
                <div id="password-error" class="text-red-500 hidden"></div>
            </div>
            <button type="submit" class="w-full p-2 text-sm text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 focus:ring-emerald-600 focus:border-emerald-600">Login</button>
        </form>
        <div class="text-center mt-5">
            <p class="text-sm text-gray-600">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-emerald-700">Register</a></p>
        </div>
    </div>
    
    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        username,
                        password
                    })
                });
                
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    document.getElementById('username-error').textContent = data.username_error;
                    document.getElementById('password-error').textContent = data.password_error;
                    document.getElementById('username-error').classList.remove('hidden');
                    document.getElementById('password-error').classList.remove('hidden');
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again.');
            }
        });
    </script>
</body>
</html>


This code creates a premium login page with a glassmorphic layout, gradients, and a form for username and password input. It uses the Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout, gradients, form for username/password, and validation rules. The form is submitted using AJAX with the Fetch API to submit credentials to `../backend/auth.php?action=login` and handle response or error alerts dynamically. The direct link to `register.php` is provided at the bottom of the page. The standard HTML input pattern validator is included to support Arabic & Latin characters.