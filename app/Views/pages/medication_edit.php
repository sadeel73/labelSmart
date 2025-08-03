<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medication</title>
    <style>
        body { background: #f4f6f8; font-family: Arial, sans-serif; }
        .form-container {
            background: #fff;
            padding: 30px;
            max-width: 600px;
            margin: 40px auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.11);
        }
        h2 { color: #1976d2; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #1976d2;}
        input[type="text"], input[type="date"], select {
            width: 100%; padding: 7px; border: 1px solid #ccc; border-radius: 4px;
        }
        .submit-btn {
            width: 100%; padding: 10px; background: #1976d2; color: #fff;
            border: none; border-radius: 4px; font-size: 16px; cursor: pointer;
        }
        .submit-btn:hover { background: #125ea2; }
        .back-link { display: block; text-align: right; margin-top: 18px; }
        .back-link a { color: #1976d2; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Edit Medication</h2>
    <form action="<?= site_url('medication/update/' . $medication['id']) ?>" method="POST">

        <div class="form-group">
            <label for="name">Medication Name</label>
            <input type="text" name="name" value="<?= esc($medication['name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="type">Type</label>
            <select name="type" required>
                <option value="">-- Select --</option>
                <?php foreach($medication_type_list as $type): ?>
                    <option value="<?= $type['id'] ?>" <?= $medication['type'] == $type['id'] ? 'selected' : '' ?>>
                        <?= esc($type['type_Eng']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="vial_content">Vial Content</label>
            <input type="text" name="vial_content" value="<?= esc($medication['vial_content']) ?>" required>
        </div>

        <div class="form-group">
            <label for="unit">Unit</label>
            <input type="text" name="unit" value="<?= esc($medication['unit']) ?>" required>
        </div>

        <div class="form-group">
            <label for="solvent">Solvent</label>
            <input type="text" name="solvent" value="<?= esc($medication['solvent']) ?>">
        </div>

        <div class="form-group">
            <label for="Reconsitution_volume">Reconstitution Volume</label>
            <input type="text" name="Reconsitution_volume" value="<?= esc($medication['Reconsitution_volume']) ?>">
        </div>

        <div class="form-group">
            <label for="Conc_after_reconsitution">Conc. After Reconstitution</label>
            <input type="text" name="Conc_after_reconsitution" value="<?= esc($medication['Conc_after_reconsitution']) ?>">
        </div>

        <div class="form-group">
            <label for="Concentration_Label">Concentration Label</label>
            <input type="text" name="Concentration_Label" value="<?= esc($medication['Concentration_Label']) ?>">
        </div>

        <div class="form-group">
            <label for="Diluent">Diluent</label>
            <input type="text" name="Diluent" value="<?= esc($medication['Diluent']) ?>">
        </div>

        <div class="form-group">
            <label for="Expiry_date">Expiry Date</label>
            <input type="date" name="Expiry_date" value="<?= esc($medication['Expiry_date']) ?>" required>
        </div>

        <button type="submit" class="submit-btn">Update Medication</button>
    </form>
    <div class="back-link">
        <a href="<?= site_url('medication-list') ?>">&laquo; Back to Medication List</a>
    </div>
</div>
</body>
</html>