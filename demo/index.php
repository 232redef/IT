<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        #puzzle {display:none; margin:20px 0;}
        .grid {display:grid; grid-template-columns:repeat(2,100px); gap:2px; width:204px;}
        .slot {width:100px; height:100px; border:2px dashed #333;}
        .piece {width:100px; height:100px; cursor:move;}
    </style>
</head>
<body>
    <?php
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $conn = new mysqli("localhost","root","","demoEKZ");
        if($conn->connect_error) die("Connection failed");

        $login = $conn->real_escape_string($_POST["login"]);
        $password = $conn->real_escape_string($_POST["password"]);

        $result = $conn->query("SELECT * FROM Users WHERE Login='$login'");
        if($result->num_rows == 1){
            $user = $result->fetch_assoc();

            // Проверяем блокировку
            if($user['blocked'] == 1){
                echo "Вы заблокированы. Обратитесь к администратору";
                exit();
            }

            // Проверяем пароль
            if($user['Password'] === $password){
                if(isset($_POST['puzzle_correct']) && $_POST['puzzle_correct'] == '1') {
                    $conn->query("UPDATE Users SET failed_attempts=0 WHERE Login='$login'");

                    if($user['admin'] == 1) {
                        header("Location: adminPanel.php");
                        exit();
                    } else {
                        echo 'hello user!';
                        exit();
                    }
                } else {
                    $failed_attempts = $user['failed_attempts'] + 1;

                    if($failed_attempts >= 3){
                        $conn->query("UPDATE Users SET failed_attempts=$failed_attempts, blocked=1 WHERE Login='$login'");
                        echo "Вы заблокированы. Обратитесь к администратору";
                    } else {
                        $conn->query("UPDATE Users SET failed_attempts=$failed_attempts WHERE Login='$login'");
                        echo "Пазл собран неправильно, попробуйте ещё раз";
                    }
                    exit();
                }
            } else {
                $failed_attempts = $user['failed_attempts'] + 1;

                if($failed_attempts >= 3){
                    $conn->query("UPDATE Users SET failed_attempts=$failed_attempts, blocked=1 WHERE Login='$login'");
                    echo "Вы заблокированы. Обратитесь к администратору";
                } else {
                    $conn->query("UPDATE Users SET failed_attempts=$failed_attempts WHERE Login='$login'");
                    echo "Неверный логин или пароль";
                }
                exit();
            }
        } else {
            echo "Неверный логин или пароль";
            exit();
        }
    }
    ?>

    <form method="POST" id="loginForm" onsubmit="return false;">
        <input type="text" name="login" placeholder="Login" required><br><br>
        <input type="text" name="password" placeholder="Password" required><br><br>
        <input type="hidden" name="puzzle_correct" id="puzzle_correct" value="0">
        <button type="button" onclick="showPuzzle()">Submit</button>
    </form>


    <div id="puzzle">
        <div style="display:flex; gap:20px;">
            <div class="grid" id="pieces"></div>
            <div class="grid" id="slots">
                <div class="slot" data-correct="1"></div>
                <div class="slot" data-correct="2"></div>
                <div class="slot" data-correct="3"></div>
                <div class="slot" data-correct="4"></div>
            </div>
        </div>
        <button onclick="check()">Check</button>
        <button onclick="shuffle()">Shuffle</button>
    </div>

    <a href="modul2.php">json file</a>

    <script>
        function showPuzzle() {
            if(document.querySelector('[name="login"]').value && document.querySelector('[name="password"]').value) {
                document.getElementById('puzzle').style.display = 'block';
                shuffle();
            } else alert('Fill fields');
        }

        function allowDrop(e) { e.preventDefault(); }
        
        function dragStart(e) { 
            e.dataTransfer.setData("text", e.target.id);
        }

        function drop(e) {
            e.preventDefault();
            const pieceId = e.dataTransfer.getData("text");
            const draggedPiece = document.getElementById(pieceId);
            
            if(e.target.classList.contains('slot')) {
                if(e.target.children.length > 0) {
                    document.getElementById('pieces').appendChild(e.target.children[0]);
                }
                e.target.appendChild(draggedPiece);
            }
        }

        function shuffle() {
            document.querySelectorAll('.slot').forEach(slot => {
                while(slot.firstChild) {
                    document.getElementById('pieces').appendChild(slot.firstChild);
                }
            });
            
            document.getElementById('pieces').innerHTML = '';
            const pieces = [1,2,3,4].sort(() => Math.random() - 0.5);
            
            pieces.forEach(pieceId => {
                const div = document.createElement('div');
                div.className = 'piece';
                div.draggable = true;
                div.id = 'piece' + pieceId;
                div.setAttribute('data-piece', pieceId);
                div.addEventListener('dragstart', dragStart);
                div.innerHTML = `<img src="captcha_images/piece${pieceId}.jpg" width="100" height="100" draggable="false">`;
                document.getElementById('pieces').appendChild(div);
            });
        }

        function check() {
            let correct = true;
            const slots = document.querySelectorAll('.slot');

            for(let i = 0; i < slots.length; i++) {
                const slot = slots[i];
                const correctPiece = slot.getAttribute('data-correct');
                const pieceInSlot = slot.querySelector('.piece');

                if(!pieceInSlot || pieceInSlot.getAttribute('data-piece') !== correctPiece) {
                    correct = false;
                    break;
                }
            }

            if(correct) {
                alert('Пазл собран!');
                document.getElementById('puzzle_correct').value = '1';
                document.getElementById('loginForm').submit();
            } else {
                alert('Неправильно собран пазл, попробуй ещё раз');
                document.getElementById('puzzle_correct').value = '0';
                shuffle();
            }
        }


        document.querySelectorAll('.slot').forEach(slot => {
            slot.addEventListener('dragover', allowDrop);
            slot.addEventListener('drop', drop);
        });

        shuffle();
    </script>
</body>
</html>