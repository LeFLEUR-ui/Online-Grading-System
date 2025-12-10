<?php
$host = getenv('DB_SERVER');
$db   = getenv('DB_NAME');
$user = getenv('DB_USERNAME');
$pass = getenv('DB_PASSWORD');
$charset = 'utf8mb4';
$subjects = [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0 text-dark">Subject Management</h4>
        <small class="text-muted">Overview of academic courses</small>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
            + Add Subject
        </button>
    </div>
</div>

<div class="card mb-5">     
    <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
        <table id="subjectTable" class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col" class="ps-4">Year</th>
                    <th scope="col">Term no.</th>
                    <th scope="col">Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">No. of Students</th>
                    <th scope="col">Section</th>
                    <th scope="col">Professor</th>
                    <th scope="col" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
<?php if ($subjects): ?>
    <?php foreach ($subjects as $sub): ?>
        <tr>
            <td class="ps-4"><?= htmlspecialchars($sub['year']) ?></td>
            <td><?= htmlspecialchars($sub['termNo']) ?></td>
            <td><?= htmlspecialchars($sub['code']) ?></td>
            <td><?= htmlspecialchars($sub['title']) ?></td>
            <td><?= htmlspecialchars($sub['students']) ?></td>
            <td><?= htmlspecialchars($sub['section']) ?></td>
            <td><?= htmlspecialchars($sub['professor']) ?></td>
            <td class="text-end pe-4">
                <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editSubjectModal" 
                        data-id="<?= $sub['id'] ?>">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteSubject(<?= $sub['id'] ?>)">Delete</button>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="8" class="text-center">No subjects available.</td>
    </tr>
<?php endif; ?>
</tbody>
        </table>
    </div>
</div>

<?php include 'partials/modals/addSubjectModal.php'; ?>
<?php include 'partials/modals/editSubjectModal.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2.39.3/dist/umd/supabase.js"></script>
