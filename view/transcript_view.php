<?php 


if (!isset($transcript_data)) {
    header("Location: ../controllar/TranscriptController.php");
    exit();
}




require '../view/header.php'; ?>

<section id="Transcript" class="section">
    <h2>Academic Transcript</h2>
    
    <?php if (empty($transcript_data)): ?>
        <p>You are not currently enrolled in any courses to display a transcript.</p>
    <?php else: ?>
        <table class="transcript-table" style="width: 100%; font-size: 20px; margin-top: 15px;">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Code</th>
                    <th>Credit Hours</th>
                    <th>Grade</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($transcript_data as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['Course']) ?></td>
                        <td><?= htmlspecialchars($row['Code']) ?></td>
                        <td><?= htmlspecialchars($row['Credit_Hours']) ?></td>
                        <td>
                            <?php 
                                echo $row['Grade'] !== NULL ? htmlspecialchars($row['Grade']) : 'N/A';
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require 'footer.php'; ?>