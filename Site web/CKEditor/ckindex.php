<?php
include "../LoginUpdated/db_conn.php";

// Insertion du nouveau commentaire
if (isset($_POST['submit'])) {
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if ($subject != '' && $message != '') {
        mysqli_query($conn, "INSERT INTO ckeditor(subject,message) VALUES('" . $subject . "','" . $message . "') ");
        header('location: ckindex.php');
    }
}

// Récupération des commentaires depuis la base de données
$comments_result = mysqli_query($conn, "SELECT * FROM ckeditor");
$comments = mysqli_fetch_all($comments_result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <style type="text/css">
        body {
            background-image: url('../LoginUpdated/img/luxury.jpg');
            background-size: cover;
            display: flex;
            align-items: center;
            height: 103vh;
        }

        .ck-editor__editable {
            min-height: 30px;
        }

        label {
            color: #fff;
            font-size: 25px;
            padding: 10px;
        }

        ul {
            color: #fff;
            font-size: 20px;
            padding: 10px;
        }

        h3 {
            color: #fff;
            font-size: 20px;
            padding: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8 mt-5" style="margin: 0 auto;">
                <!-- Formulaire pour soumettre un nouveau commentaire -->
                <form method="post" action="ckindex.php">
                    <div class="form-group mb-4">
                        <label class="control-label col-sm-2" for="Sujet">Sujet:</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="subject" placeholder="Entrez votre sujet"
                                name="subject" value="">
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label class="control-label col-sm-2" for="message">Avis:</label>
                        <div class="col-sm-10">
                            <textarea class="form-control editor" name="message"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                            <input type="submit" class="btn btn-info" name="submit" value="Submit">
                        </div>
                    </div>
                </form>
                <!-- Affichage des commentaires existants -->
                <?php if (!empty($comments)): ?>
                    <div class="mt-5">
                        <h3>Avis des clients WAZ LOCATION :</h3>
                        <ul>
                            <?php foreach ($comments as $comment): ?>
                                <li><strong>Sujet:</strong> <?php echo $comment['subject']; ?> - <strong>Avis:</strong>
                                    <?php echo $comment['message']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Script CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/35.4.0/classic/ckeditor.js"></script>
    <script type="text/javascript">
        ClassicEditor
            .create(document.querySelector('.editor'), {
                ckfinder: {
                    uploadUrl: "ckfileupload.php",
                }
            })
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>