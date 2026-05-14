<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Faisal Almarshedi - Portfolio</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <nav>
        <a href="#home">Home</a>
        <a href="#about">About Me</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#contact">Contact</a>
        <button onclick="toggleDarkMode()">Dark Mode</button>
    </nav>

    <!-- Fetching Home Content from Database -->
    <section id="home">
        <?php
        $sql = "SELECT title, content FROM page_info WHERE section_name='home'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<h1>" . $row["title"] . "</h1>";
            echo "<p>" . $row["content"] . "</p>";
        } else {
            echo "<h1>Welcome</h1><p>Content not found.</p>";
        }
        ?>
    </section>

    <!-- Fetching About Content from Database -->
    <section id="about">
        <?php
        $sql = "SELECT title, content FROM page_info WHERE section_name='about'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<h2>" . $row["title"] . "</h2>";
            echo "<p>" . $row["content"] . "</p>";
        } else {
            echo "<h2>About Me</h2><p>Content not found.</p>";
        }
        ?>
    </section>

    <!-- Fetching Skills from Database -->
    <section id="skills">
        <h2>Skills</h2>
        <ul>
            <?php
            $sql = "SELECT skill_name FROM skills";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<li>" . $row["skill_name"] . "</li>";
                }
            } else {
                echo "<li>No skills found.</li>";
            }
            ?>
        </ul>
    </section>

    <!-- Fetching Projects from Database -->
    <section id="projects">
        <h2>Projects</h2>
        <div>
            <?php
            $sql = "SELECT project_title, project_desc FROM projects";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='project-card'>";
                    echo "<h3>" . $row["project_title"] . "</h3>";
                    echo "<p>" . $row["project_desc"] . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>No projects found.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Contact form sending data to database -->
    <section id="contact">
        <h2>Contact Me</h2>
        <form action="process.php" method="post" onsubmit="return validateContactForm()">
            Name: <input type="text" id="name" name="name"><br>
            Email: <input type="text" id="email" name="email"><br>
            Message: <input type="text" id="message" name="message" style="height: 60px;"><br>
            <input type="submit" value="Submit">
        </form>
        <p id="formMessage" style="color: red;"></p>
    </section>

    <script src="script.js"></script>

</body>
</html>
