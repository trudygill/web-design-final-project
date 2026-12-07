<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';
$edit_item = null;

// 1. DELETE operation
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM commissions WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    $message = "Commission request deleted.";
}

// 2. LOAD RECORD FOR EDITING (part of Update)
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM commissions WHERE id = ? AND user_id = ?");
    $stmt->execute([$edit_id, $user_id]);
    $edit_item = $stmt->fetch();
}

// 3. CREATE OR UPDATE operation on form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $project_title = trim($_POST['project_title'] ?? '');
    $service_type = trim($_POST['service_type'] ?? '');
    $budget = trim($_POST['budget'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $commission_id = !empty($_POST['commission_id']) ? (int)$_POST['commission_id'] : null;

    if (empty($project_title) || empty($service_type) || empty($budget) || empty($deadline) || empty($description)) {
        $error = "Please fill out all fields.";
    } elseif ($commission_id) {
        // UPDATE existing record
        $stmt = $pdo->prepare("UPDATE commissions SET project_title = ?, service_type = ?, budget = ?, deadline = ?, description = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$project_title, $service_type, $budget, $deadline, $description, $commission_id, $user_id]);
        $message = "Commission request updated successfully!";
        $edit_item = null;
    } else {
        // CREATE new record
        $stmt = $pdo->prepare("INSERT INTO commissions (user_id, project_title, service_type, budget, deadline, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $project_title, $service_type, $budget, $deadline, $description]);
        $message = "New design commission submitted!";
    }
}

// 4. READ all commissions belonging to the logged-in user
$stmt = $pdo->prepare("SELECT * FROM commissions WHERE user_id = ? ORDER BY updated_at DESC");
$stmt->execute([$user_id]);
$commissions = $stmt->fetchAll();

include 'includes/header.php';
?>

<main>
    <section>
        <p class="eyebrow">04 / DESIGN REQUESTS</p>
        <h2>Design Commissions</h2>
        <p>Submit a custom graphic design brief, update project details, or manage your active requests.</p>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="crud-grid">
            <!-- LEFT: CREATE / UPDATE FORM -->
            <div>
                <h3><?= $edit_item ? 'Edit Commission Request' : 'Request a New Design' ?></h3>
                <form method="POST" action="commissions.php" class="styled-form" novalidate>
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="commission_id" value="<?= $edit_item['id'] ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="project_title">Project Title</label>
                        <input type="text" id="project_title" name="project_title" required
                               value="<?= htmlspecialchars($edit_item['project_title'] ?? '') ?>"
                               placeholder="e.g. Event Flyer or Brand Logo">
                    </div>

                    <div class="form-group">
                        <label for="service_type">Service Category</label>
                        <select id="service_type" name="service_type" required>
                            <?php
                            $types = ['Logo & Branding', 'Poster / Print Design', 'Photo Manipulation', 'Vector Illustration'];
                            $selected = $edit_item['service_type'] ?? '';
                            foreach ($types as $t) {
                                $sel = ($selected === $t) ? 'selected' : '';
                                echo "<option value=\"" . htmlspecialchars($t) . "\" $sel>" . htmlspecialchars($t) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="budget">Estimated Budget</label>
                        <input type="text" id="budget" name="budget" required
                               value="<?= htmlspecialchars($edit_item['budget'] ?? '') ?>"
                               placeholder="e.g. $150 EC / $60 USD">
                    </div>

                    <div class="form-group">
                        <label for="deadline">Target Deadline</label>
                        <input type="date" id="deadline" name="deadline" required
                               value="<?= htmlspecialchars($edit_item['deadline'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Design Brief &amp; Notes</label>
                        <textarea id="description" name="description" rows="4" required
                                  placeholder="Describe colors, dimensions, text, or visual references..."><?= htmlspecialchars($edit_item['description'] ?? '') ?></textarea>
                    </div>

                    <div style="display:flex; gap:12px;">
                        <button type="submit" class="button"><?= $edit_item ? 'Save Changes' : 'Submit Request' ?></button>
                        <?php if ($edit_item): ?>
                            <a href="commissions.php" class="button" style="background:#706e67;">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- RIGHT: READ / DELETE LIST -->
            <div>
                <h3>Your Submitted Requests (<?= count($commissions) ?>)</h3>
                <?php if (empty($commissions)): ?>
                    <p style="margin-top:16px; color:#5c5b55;">You haven't submitted any commission requests yet. Use the form on the left to create one.</p>
                <?php else: ?>
                    <div class="commission-list" style="margin-top:20px;">
                        <?php foreach ($commissions as $item): ?>
                            <article class="commission-card">
                                <div class="commission-header">
                                    <strong><?= htmlspecialchars($item['project_title']) ?></strong>
                                    <span class="badge"><?= htmlspecialchars($item['status']) ?></span>
                                </div>
                                <p style="font-size:0.86rem; color:#706e67; margin-bottom:8px;">
                                    <?= htmlspecialchars($item['service_type']) ?> &bull; Budget: <?= htmlspecialchars($item['budget']) ?> &bull; Due: <?= htmlspecialchars($item['deadline']) ?>
                                </p>
                                <p style="font-size:0.93rem; color:#333;"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
                                <div class="commission-actions">
                                    <a href="commissions.php?edit=<?= $item['id'] ?>" class="btn-small">Edit</a>
                                    <a href="commissions.php?delete=<?= $item['id'] ?>" class="btn-small btn-danger"
                                       onclick="return confirm('Delete this commission request?');">Delete</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>