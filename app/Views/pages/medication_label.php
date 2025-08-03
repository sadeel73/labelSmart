<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medication Label</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .label-box {
            border: 2px dashed black;
            padding: 20px;
            max-width: 500px;
            margin: auto;
        }
        .label-box h2 { margin-bottom: 10px; }
        .label-box p { margin: 5px 0; }
        .print-btn {
            display: block;
            margin: 20px auto;
            background: #1976d2;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

<div class="label-box">
    <h2><?= esc($medication['name']) ?></h2>
    <p><strong>Type:</strong> <?= esc($medication['type']) ?></p>
    <p><strong>Vial Content:</strong> <?= esc($medication['vial_content']) ?></p>
    <p><strong>Unit:</strong> <?= esc($medication['unit']) ?></p>
    <p><strong>Solvent:</strong> <?= esc($medication['solvent']) ?></p>
    <p><strong>Volume after Reconstitution:</strong> <?= esc($medication['Reconsitution_volume']) ?></p>
    <p><strong>Conc. after Reconstitution:</strong> <?= esc($medication['Conc_after_reconsitution']) ?></p>
    <p><strong>Label:</strong> <?= esc($medication['Concentration_Label']) ?></p>
    <p><strong>Diluent:</strong> <?= esc($medication['Diluent']) ?></p>
    <p><strong>Expiry Date:</strong> <?= esc($medication['Expiry_date']) ?></p>

    <?php if ($notes): ?>
        <p><strong>Notes:</strong> <?= esc($notes) ?></p>
    <?php endif; ?>
</div>

<button class="print-btn" onclick="window.print()">🖨️ Print Label</button>

</body>
</html>