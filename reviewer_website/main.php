<?php
error_reporting(E_ALL & ~E_WARNING); // Hide harmless warnings

$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'User';

// Questions + Answers
$questions = [
    "An implementation with considerable modifications to the ERP software package" => "chocolate implementation",
    "An information System that is unable to freely communicate with other information management system" => "silo system",
    "A process of connecting sub-systems (components) into a single larger system that function as one." => "system integration",
    "A federal law that established sweeping auditing and financial regulations for public companies." => "sarbanes oxley act",
    "A point of congression in a product system that occurs when workloads arrive too quickly for the production process to handle." => "bottleneck",
    "Are the specific kind of enterprise system to integrate data across and be comprehensive in supporting all the major functions of the organization" => "enterprise resource planning system",
    "systems in the mid-1970s, which mainly involved planning the product or parts requirements according to the master production schedule." => "material requirements planning",
    "was introduced in the 1980s with an emphasis on optimizing manufacturing processes by synchronizing the materials with production requirements" => "Manufacturing Resources Planning",
    "is a series of tasks or activities grouped to achieve a business function or goal." => "Business Process",
    "is a blueprint of the actual ERP system and transforms the high-level ERP implementation strategy into an information flow with interrelationships in the organization" => "ERP Architecture",
    "as-is" => "vanilla implementation",
    "are better for sharing unstructured data and collaboration and focus was on external integration (interorganizational)" => "e-Business",
    "are better for sharing structured or transaction data and initial focus was on internal data integration." => "ERP",
    "represent a preliminary stage in creating user information, the ultimate aim is to develop comprehensive data based on solid user research." => "Proto Personas",
    "are directly related to the process a system has to perform or data it needs to contain. They explain what the system should do." => "Functional Requirements",
    "pertain to behavioral properties that a system must have, including operational, performance, security, and cultural and political. These requirements define how a system or software is supposed to be or its system properties." => "Non-Functional Requirements",
    "also referred to as requirements specification document." => "Requirements Definition Report",
    "detailed, personalized data" => "Interviews",
    "large-scale data collection" => "Questionnaires",
    "real-world process insight" => "Observation",
    "existing process/data understanding" => "Document Review",
    "Focus Groups- collaborative requirement gathering" => "Joint Application Development",
    "defines or constrains some aspect of business and always resolves to either true or false" => "Business Rules",
    "describes the rationale of how an organization creates, delivers, and captures value, in economic, social, cultural or other contexts." => "Business Model",
    "what do you call to the process of business model construction and modification" => "business model innovation",
    "the system will be conceived, built, operated, and, eventually, pass into history." => "life cycle cost",
    "is expected to have the strongest rebound in 2021 (7.2%) due to the acceleration of digitalization efforts by enterprises supporting a remote workforce" => "enterprise software",
    "software solution created for as pecific user" => "bespoke",
    "It is a product developed for the mass-market, which means it is expected to respond to the needs of as many users as possible" => "Commercial off-the-shelf",
    "is an alternative to what exists. It's a different flavor of something that's already familiar." => "variant",
    "refers to the complications that arise when multiple applications share dynamic link libraries (DLLs) with conflicting versions, leading to application errors, crashes, or system instability." => "Dynamic Link Library Hell"
];

$results = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($questions as $question => $answer) {
        // Generate unique input name
        $inputName = str_replace(' ', '_', substr(md5($question), 0, 10));

        // ✅ Check if the form field exists before using it
        if (isset($_POST[$inputName])) {
            $userAnswer = strtolower(trim($_POST[$inputName]));

            if ($userAnswer === strtolower($answer)) {
                $results[$question] = "<p class='correct'>✅ Correct!</p>";
            } else {
                $results[$question] = "<p class='wrong'>❌ Incorrect! The correct answer is: <strong>$answer</strong></p>";
            }
        } else {
            // Handles missing fields safely
            $results[$question] = "<p class='wrong'>⚠️ No answer provided for this question.</p>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Midterm Reviewer</title>
<style>
    /* Base Styles */
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #c2e9fb, #a1c4fd);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        margin: 0;
        padding: 30px 15px;
    }

    .review-box {
        background: white;
        padding: 30px;
        border-radius: 20px;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        box-sizing: border-box;
    }

    h2 {
        color: #333;
        text-align: center;
        margin-bottom: 25px;
        font-size: 1.8rem;
    }

    .question {
        margin-bottom: 20px;
    }

    p {
        color: #444;
        font-size: 1rem;
        line-height: 1.4;
    }

    input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border: 2px solid #ccc;
        border-radius: 10px;
        font-size: 1rem;
        transition: 0.3s;
        box-sizing: border-box;
    }

    input[type="text"]:focus {
        border-color: #66a6ff;
        outline: none;
    }

    button {
        display: block;
        margin: 25px auto 0;
        padding: 12px 25px;
        background-color: #66a6ff;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
        max-width: 250px;
    }

    button:hover {
        background-color: #5591f5;
    }

    .correct {
        color: #2ecc71;
        font-weight: bold;
        margin-top: 8px;
    }

    .wrong {
        color: #e74c3c;
        font-weight: bold;
        margin-top: 8px;
    }

    .back-btn {
        display: inline-block;
        text-decoration: none;
        color: #66a6ff;
        font-size: 0.95rem;
        margin-bottom: 15px;
        text-align: left;
        display: block;
    }

    .back-btn:hover {
        text-decoration: underline;
    }

    /* 📱 Responsive Styles */
    @media (max-width: 600px) {
        .review-box {
            padding: 20px;
            border-radius: 15px;
        }
        h2 {
            font-size: 1.5rem;
        }
        p {
            font-size: 0.95rem;
        }
        input[type="text"], button {
            font-size: 0.9rem;
        }
    }
</style>
</head>
<body>
    <div class="review-box">
        <a href="index.php" class="back-btn">← Back to First Page</a>
        <h2>Hello, <?php echo $name; ?> 👋<br>SIA KAAWAN MO KAMI</h2>

        <form method="POST">
            <?php foreach ($questions as $question => $answer): 
                $inputName = str_replace(' ', '_', substr(md5($question), 0, 10)); 
            ?>
                <div class="question">
                    <p><strong>Q:</strong> <?php echo $question; ?></p>
                    <input type="text" name="<?php echo $inputName; ?>" placeholder="Type your answer..." required>
                    <?php if (isset($results[$question])) echo $results[$question]; ?>
                </div>
            <?php endforeach; ?>

            <button type="submit">Submit Answers</button>
        </form>
    </div>
</body>
</html>
