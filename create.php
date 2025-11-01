<?php
include('db_info.php');

try {
    $conn = new PDO(CONNECTION_STR, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo("Error connecting to database: " . $e->getMessage());
}

$id = $_GET['id'] ?? null;
$title = $year = $director = $genre = $description = "";
$genres = $conn->query("select id, genre from genres order by genre asc;");


if($id) {
    $query = $conn->prepare(
        "select m.title, m.year, m.director, g.genre, m.description
            from movies m join genres g on m.genre_id = g.id
            where m.id = :id;"
    );
    $query->bindParam(':id', $id);
    $query->execute();
    $movie_info = $query->fetch(PDO::FETCH_ASSOC);

    if($movie_info) {
        $title = $movie_info['title'];
        $year = $movie_info['year'];
        $director = $movie_info['director'];
        $genre = $movie_info['genre'];
        $description = $movie_info['description'];
    } else {
        echo("Movie not found.");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $year = $_POST['year'];  
    $director = $_POST['director'];
    $genre_id = $_POST['genre_id'];
    $description = $_POST['description'];

    if(empty($title) || empty($year) || empty($director) || empty($genre_id) || empty($description)) {
        echo("All fields are required.");
    } else {
        try {
            if ($id) {
                $query = $conn->prepare("
                    update movies
                        set title = :title, year = :year, director = :director, genre_id = :genre_id, description = :description
                        where id = :id;
                ");
                $query->bindParam(':id', $id);
            } else {
                $query = $conn->prepare("
                    insert into movies(title, year, director, genre_id, description)
                        values(:title, :year, :director, :genre_id, :description);
                ");
            } 

            $query->bindParam(':title', $title);
            $query->bindParam(':year', $year);  
            $query->bindParam(':director', $director);
            $query->bindParam(':genre_id', $genre_id);
            $query->bindParam(':description', $description);
            $query->execute();

            header("Location: index.php"); exit();

        } catch (PDOException $e) {
            echo("Error inserting movie: " . $e->getMessage());
        }  
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./styles/create.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
        <title>Add Movie</title>
    </head>
    <body>
        <form class="form-container" method="POST"> 
            <h1><?= $id ? "Edit Movie" : "Add a New Movie" ?></h1>

            <label for="title">Title:</label>
            <input type="text" name="title" value="<?=htmlspecialchars($title)?>" required />
            <label for="year">Year:</label>
            <input type="text" name="year" value="<?=htmlspecialchars($year)?>" required />
            <label for="director">Director:</label>
            <input type="text" name="director" value="<?=htmlspecialchars($director)?>" required />
            <label for="genre">Genre:</label>
            <select name="genre_id" required>
                <option value="">Select</option>
                <?php
                    while($row = $genres->fetch(PDO::FETCH_ASSOC)) {
                        $gen_selected = (isset($genre) && $row['genre'] == $genre) ? "selected" : "";
                        echo "<option value='" . htmlspecialchars($row['id']) . "' $gen_selected>" . htmlspecialchars($row['genre']) . "</option>";
                    }
                ?>
            </select>
            <label for="description">Description:</label>
            <textarea name="description"required><?=htmlspecialchars($description)?></textarea>
            <button class="addEdit-btn" type="submit"><?= $id ? "Update" : "Add" ?></button>
        </form>

    </body>
</html>