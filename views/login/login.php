<?php 
session_start();

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_id'])) {
    header("Location: ../../index.php");
    exit();
}

include '../../php/links/links.php'; 
?>

<div class="container-ct">
    <div class="img img-avatar">
        <img src="../../assets/img/login.svg" alt="">
    </div>
    <div class="login-container">
        <form action="../../controller/controllerLogin.php?action=login" method="POST" id="loginForm">
            <img class="avatar" src="../../assets/img/avatar.svg" alt="">
            <h2>Bienvenido/a!</h2>
            
            <?php
            // Mostrar mensaje de error si existe
            if (isset($_SESSION['error_login'])) {
                echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error_login']) . '</div>';
                unset($_SESSION['error_login']);
            }
            
            // Mostrar mensaje de éxito (por ejemplo, al crear cuenta)
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
                unset($_SESSION['success_message']);
            }
            ?>
            
            <div class="input-div one">
                <div class="i">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div>
                    <h5>Usuario</h5>
                    <input type="text" name="usuario" class="input" required>
                </div>
            </div>
            <div class="input-div two">
                <div class="i">
                    <i class="bi bi-lock"></i>
                </div>
                <div>
                    <h5>Contraseña</h5>
                    <input type="password" name="password" class="input" required>
                </div>
            </div>
            <a href="../account/account.php">Crear Cuenta</a>
            <a href="#">Olvidaste la contraseña?</a>
           
            <button type="submit" class="btn" id="bt-login">Entrar</button>
        </form>
    </div>
</div>

<script>
    const inputs = document.querySelectorAll('.input');

    function focusFunc() {
        let parent = this.parentNode.parentNode;
        parent.classList.add('focus');
        
        const h5 = this.parentNode.querySelector('h5');
        h5.classList.add('active');
    }

    function blurFunc() {
        let parent = this.parentNode.parentNode;
        if (this.value == "") {
            parent.classList.remove('focus');
            
            const h5 = this.parentNode.querySelector('h5');
            h5.classList.remove('active');
        }
    }

    inputs.forEach(input => {
        input.addEventListener('focus', focusFunc);
        input.addEventListener('blur', blurFunc);
    });

    // Validación adicional del formulario
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const usuario = document.querySelector('input[name="usuario"]').value.trim();
        const password = document.querySelector('input[name="password"]').value;

        if (usuario === '' || password === '') {
            e.preventDefault();
            alert('Por favor, completa todos los campos');
        }
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poiret+One&display=swap');

    .container-ct {
        width: 100%;
        height: 100vh;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-gap: 3rem;
        padding: 2rem;
        margin: 0 auto;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }

    .container-ct img {
        max-width: 80%;
        max-height: 400px;
        margin: 0 auto;
        display: block;
    }

    .login-container .img {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-container .img img {
        width: 500px;
    }

    .login-container {
        display: flex;
        align-items: center;
        text-align: center;
    }

    .login-container form {
        width: 360px;
    }

    .avatar {
        width: 100px;
    }

    .login-container form h2 {
        font-size: 2.9rem;
        text-transform: uppercase;
        margin: 15px 0;
        color: #333;
    }

    /* Estilos para alertas */
    .alert {
        padding: 12px 20px;
        margin: 15px 0;
        border-radius: 8px;
        font-size: 14px;
        text-align: left;
    }

    .alert-error {
        background-color: #fee;
        color: #c33;
        border: 1px solid #fcc;
    }

    .alert-success {
        background-color: #efe;
        color: #3c3;
        border: 1px solid #cfc;
    }

    .login-container .input-div {
        position: relative;
        display: grid;
        grid-template-columns: 7% 93%;
        margin: 25px 0;
        padding: 5px 0;
        border-bottom: 2px solid #d9d9d9;
    }

    .input-div:after,
    .input-div:before {
        content: '';
        position: absolute;
        bottom: -2px;
        width: 0;
        height: 2px;
        background-color: #fcc24ef4;
        transition: .3s;
    }

    .input-div:after {
        right: 50%;
    }

    .input-div:before {
        left: 50%;
    }

    .input-div.focus .i i {
        color: #fcc24ef4;
    }

    .input-div.focus div h5 {
        top: -5px;
        font-size: 15px;
    }

    .login-container .input-div>div h5.active {
        top: -12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .input-div.focus:after,
    .input-div.focus:before {
        width: 50%;
    }

    .input-div .one {
        margin-top: 0;
    }

    .input-div .two {
        margin-bottom: 4px;
    }

    .login-container .i {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-container .i i {
        color: #d9d9d9;
        transition: .3s;
    }

    .login-container .input-div>div {
        position: relative;
        height: 45px;
    }

    .login-container .input-div>div h5 {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 18px;
        transition: .3s;
    }

    .login-container .input {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        border: none;
        outline: none;
        background: none;
        padding: 0.5rem 0.7rem;
        font-size: 1.2rem;
        color: #555;
    }

    .login-container a {
        display: block;
        text-decoration: none;
        color: #999;
        font-size: 0.9rem;
        transition: .3s;
    }

    #bt-login {
        text-align: center;
        font-size: 23px;
    }

    a:hover {
        color: #fcc24ef4;
    }

    .login-container .btn {
        display: block;
        width: 100%;
        height: 50px;
        border-radius: 25px;
        margin: 1rem 0;
        font-size: 1.2rem;
        outline: none;
        border: none;
        background-image: linear-gradient(to right, #f4ce82f4, #cf9828f4, #be6532ff);
        cursor: pointer;
        color: #fff;
        background-size: 200%;
        transition: .5s;
        text-transform: uppercase;
    }

    .btn:hover {
        background-position: right;
    }

    @media screen and (max-width: 1050px) {
        .container-ct {
            grid-gap: 5rem;
        }
    }

    @media screen and (max-width: 1000px) {
        form {
            width: 290px;
        }

        form h2 {
            font-size: 2.4rem;
            margin: 8px 0;
        }

        .img img {
            width: 400px;
        }
    }

    @media screen and (max-width: 900px) {
        .img {
            display: none;
        }

        .container-ct {
            grid-template-columns: 1fr;
        }

        .login-container {
            justify-content: center;
        }
    }
</style>