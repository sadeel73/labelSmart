<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Medication to Print</title>
    <style>
        body { height: 100%;  width: 100%; font-family: Arial; background-color: #f4f4f4;  }
        h2{
            color: rgba(29, 91, 172, 1);
        }
        .container {  max-width: 600px; margin: 100px; background: white; padding: 20px; border-radius: 8px;  }
        label, select, textarea {color: rgba(29, 91, 172, 1); display: block; width: 100%; margin-top: 10px; }
        button { margin-top: 15px; padding: 10px 15px; background: #1976d2; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h2>Select Medication to Print</h2>
    <form action="<?= route_to('medication.view.label') ?>" method="POST">
        <label for="medication_id">Choose a medication:</label>
        <select name="medication_id" required>
            <option value="">-- Select --</option>
            <?php foreach ($medications as $med): ?>
                <option value="<?= $med['id'] ?>"><?= esc($med['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="notes">Notes (optional):</label>
        <textarea name="notes" rows="4" placeholder="Any extra notes to include..."></textarea>

        <button type="submit">Generate Label</button>
    </form>
</div>
</body>
</html>