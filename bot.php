<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chatbot in PHP</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
</head>
<body>
    <div class="wrapper">
        <div class="title">Simple Online Chatbot</div>
        <div class="form">
            <div class="bot-inbox inbox">
                <div class="icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="msg-header">
                    <p>Hai semua, perlu
                    <br>suatu bantuan?</p>
                </div>
            </div>
        </div>
        <div class="typing-field">
            <div class="input-data">
                <input id="data" type="text" placeholder="Type something here.." required>
                <button id="send-btn">Send</button>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function(){
        $("#send-btn").on("click", function(){
            $value = $("#data").val();
            // Cek jika input tidak kosong
            if ($value.trim() === "") {
                return; // Hentikan jika kosong
            }

            $msg = '<div class="user-inbox inbox"><div class="msg-header"><p>'+ $value +'</p></div></div>';
            $(".form").append($msg);
            
            // PERBAIKAN: Error penutup kutip (sumber [cite: 424])
            $("#data").val(""); 
            
            // start ajax code
            $.ajax({
                url: 'message.php', // [cite: 427]
                type: 'POST',       // [cite: 428]
                data: 'text='+$value, // [cite: 429]
                success: function(result){
                    $replay = '<div class="bot-inbox inbox"><div class="icon"><i class="fas fa-user"></i></div><div class="msg-header"><p>'+ result +'</p></div></div>';
                    
                    // PERBAIKAN: Kode ini harus di dalam 'success'
                    $(".form").append($replay); 
                    // Scroll otomatis ke bawah
                    $(".form").scrollTop($(".form")[0].scrollHeight);
                }
            });
        });
        
        // Menambahkan fungsionalitas 'Enter'
        $("#data").on("keypress", function(e){
            if(e.which == 13){ // 13 adalah kode tombol Enter
                $("#send-btn").click(); // Picu tombol kirim
            }
        });
    });
    // PERBAIKAN: Menghapus '}' [cite: 435] dan kode di luar blok [cite: 436, 438]
    </script>
</body>
</html>