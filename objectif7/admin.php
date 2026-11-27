<?php
// admin.php : page de gestion des demandes. Le tableau est chargé par AJAX (admin.js).
require 'admin_common.php';

$pageTitle = 'Proposals';
require __DIR__ . '/admin_header.php';
?>

<main>
    <h2>Project support requests</h2>

    <p id="message" role="status" hidden></p>

    <p class="filters" id="tabs"></p>
    <p class="filters" id="filters"></p>

   

    <div class="table-wrap">
        <table class="admin-table">
            <caption>Proposals received (most recent first)</caption>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Date</th>
                    <th scope="col">Applicant</th>
                    <th scope="col">Program / Call</th>
                    <th scope="col">Team</th>
                    <th scope="col">Files</th>
                    <th scope="col">Details</th>
                    <th scope="col">Status and remarks</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="proposalsBody">
                <tr><td colspan="9">Loading...</td></tr>
            </tbody>
        </table>
    </div>

    <noscript><p class="error">JavaScript is required to display the proposals.</p></noscript>
</main>

<script src="admin.js"></script>
</body>
</html>