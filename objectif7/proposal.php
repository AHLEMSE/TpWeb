<?php
// proposal.php : page du formulaire de proposition (utilisateurs connectés seulement)
require 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php?next=proposal.php');   // login, puis retour ici
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add proposal - Project Holder</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-4.0.0.min.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>
<header>
    <nav>
        <ul class="menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="logout.php">Logout (<?= e($_SESSION['user_name']) ?>)</a></li>
        </ul>
    </nav>
</header>

<main>
    <h2>Add a proposal</h2>

    <form method="post" action="submit.php" enctype="multipart/form-data" id="proposalPageForm">

        <fieldset>
            <legend>Project Information</legend>
            <textarea name="proposal" rows="10" cols="50" placeholder="Enter project information"></textarea>
            <br/>
            <label for="program">Choose a program:</label>
            <select id="program" name="program" required>
                <option value="horizon">Horizon</option>
                <option value="cbhe">CBHE</option>
                <option value="pnr">PNR</option>
                <option value="cnepru">CNEPRU</option>
            </select>
            <br/>
            <label for="call">Select a call:</label>
            <select id="call" name="call" required>
                <option value="horizons">Horizons</option>
                <option value="erasmus">Erasmus</option>
                <option value="prima">Prima</option>
            </select>
        </fieldset>
        <br/>

        <fieldset>
            <legend>Partners</legend>
            <label for="partners">Partner information:</label><br/>
            <textarea id="partners" name="partners" rows="6" cols="50"
                placeholder="For each partner: institution name, country, contact person, email, role in the project"></textarea>
        </fieldset>

        <label for="support">Support needs</label><br/>
        <textarea id="support" name="support" rows="4" cols="50" placeholder="Describe the support you need for your project"></textarea><br/>

        <label for="document">Add Document</label><br/>
        <input type="file" id="document" name="documents[]" accept=".pdf" multiple />

        <fieldset>
            <legend>Team Members</legend>
            <table>
                <caption>Project members</caption>
                <thead>
                    <tr>
                        <th scope="col" rowspan="2" class="sortable" data-col="0">Institution</th>
                        <th scope="col" colspan="3">Member</th>
                    </tr>
                    <tr>
                        <th scope="col" class="sortable" data-col="1">Name</th>
                        <th scope="col" class="sortable" data-col="2">Grade</th>
                        <th scope="col" class="sortable" data-col="3">Role</th>
                    </tr>
                    <tr class="search-row">
                        <td><input type="search" class="col-search" data-col="0" placeholder="Search..." aria-label="Search institution"></td>
                        <td><input type="search" class="col-search" data-col="1" placeholder="Search..." aria-label="Search name"></td>
                        <td><input type="search" class="col-search" data-col="2" placeholder="Search..." aria-label="Search grade"></td>
                        <td><input type="search" class="col-search" data-col="3" placeholder="Search..." aria-label="Search role"></td>
                    </tr>
                </thead>
                <tbody id="membersBody">
                    <tr>
                        <td><input type="text" name="institution[]" aria-label="Institution" placeholder="Institution"></td>
                        <td><input type="text" name="member_name[]" aria-label="Name" placeholder="Full name"></td>
                        <td>
                            <select name="grade[]" aria-label="Grade">
                                <option value="professor">Professor</option>
                                <option value="associate">Associate Professor</option>
                                <option value="lecturer">Lecturer</option>
                                <option value="phd">PhD Student</option>
                            </select>
                        </td>
                        <td>
                            <select name="role[]" aria-label="Role">
                                <option value="coordinator">Coordinator</option>
                                <option value="researcher">Researcher</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><input type="text" name="institution[]" aria-label="Institution" placeholder="Institution"></td>
                        <td><input type="text" name="member_name[]" aria-label="Name" placeholder="Full name"></td>
                        <td>
                            <select name="grade[]" aria-label="Grade">
                                <option value="professor">Professor</option>
                                <option value="associate">Associate Professor</option>
                                <option value="lecturer">Lecturer</option>
                                <option value="phd">PhD Student</option>
                            </select>
                        </td>
                        <td>
                            <select name="role[]" aria-label="Role">
                                <option value="coordinator">Coordinator</option>
                                <option value="researcher">Researcher</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="button" id="addRowBtn">+ Add member</button>
        </fieldset>

        <button type="submit" name="action" value="draft" formnovalidate>Save Draft</button>
        <!--formnovalidate on Save Draft skips the required checks-->
        <button type="submit" name="action" value="submit">Submit</button>
    </form>
</main>
</body>
</html>