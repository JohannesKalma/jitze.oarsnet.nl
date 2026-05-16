<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Masonry Gallery</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f4f4f4; }
        
        /* The Masonry Container */
        .masonry-container {
            column-count: 3; /* Number of columns */
            column-gap: 15px; /* Spacing between columns */
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* The Individual Image Cards */
        .masonry-item {
            display: inline-block;
            width: 100%;
            margin-bottom: 15px; /* Spacing between rows */
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .masonry-item img {
            display: block;
            width: 100%;
            height: auto; /* Maintains aspect ratio */
            transition: transform 0.3s ease;
        }

        .masonry-item img:hover {
            transform: scale(1.05);
        }

        /* Responsive adjustments */
        @media (max-width: 900px) { .masonry-container { column-count: 2; } }
        @media (max-width: 600px) { .masonry-container { column-count: 1; } }
    </style>
</head>
<body>

    <div class="masonry-container">
        <?php
        $dir = "images/";
        
        // Scan folder for .jpg files
        $images = glob($dir . "*.jpg");

        if ($images) {
            foreach ($images as $image) {
                echo '<div class="masonry-item">';
                echo '    <img src="' . $image . '" alt="Gallery Image">';
                echo '</div>';
            }
        } else {
            echo '<p>No images found in the "images" folder.</p>';
        }
        ?>
    </div>

</body>
</html>