<?php

include ('db_info.php');

try {
    $conn =  new PDO(CONNECTION_STR, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "
            select m.id, m.title, m.year, m.director, g.genre, m.description
	            from movies m join genres g on m.genre_id = g.id;
        ";
    $result = $conn->query($query);

} catch (PDOException $e) {
    echo("Error connecting to database: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Movies List</title>
        <link rel="stylesheet" href="./styles/index.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    </head>
    <body>
        <h1>Movies</h1>
        <div class="movie-container">
            <?php
                if($result->rowCount() == 0) {
                    echo "<p>Sorry. There are no movies to show</p>";
                }
                else {
                    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        echo <<<HTML
                            <div class="movie-card">
                                <div class="film-img">
                                    <p class="film-tag">{$row['year']}</p>
                                    <p class="film-tag">{$row['genre']}</p>
                                </div>
                                <h2>{$row['title']}</h2>
                                <p id="directed-by">Directed by {$row['director']}</p>
                                <p class="descript">{$row['description']}</p>
                                <div class="btn-container">
                                    <a class="btn edit-btn" href="./create.php?id={$row['id']}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="icon">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1
                                                2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897
                                                1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0
                                                0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1
                                                15.75 21H5.25A2.25 2.25 0 0 1
                                                3 18.75V8.25A2.25 2.25 0 0 1
                                                5.25 6H10" />
                                        </svg> Edit
                                    </a>
                                    <a class="btn delete-btn" href="./delete.php?id={$row['id']}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="icon">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26
                                                9m9.968-3.21c.342.052.682.107
                                                1.022.166m-1.022-.165L18.16
                                                19.673a2.25 2.25 0 0 1-2.244
                                                2.077H8.084a2.25 2.25 0 0
                                                1-2.244-2.077L4.772
                                                5.79m14.456 0a48.108 48.108
                                                0 0 0-3.478-.397m-12
                                                .562c.34-.059.68-.114
                                                1.022-.165m0 0a48.11 48.11
                                                0 0 1 3.478-.397m7.5
                                                0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964
                                                51.964 0 0 0-3.32
                                                0c-1.18.037-2.09 1.022-2.09
                                                2.201v.916m7.5 0a48.667
                                                48.667 0 0 0-7.5 0" />
                                        </svg> Delete
                                    </a>
                                </div>
                            </div>
                        HTML;
                    }
                }  
            ?>
        </div>
        <a class="add-btn" href="create.php">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="add-icon">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        </a>
    </body>
</html>