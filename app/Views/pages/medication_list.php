<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medication List</title>
    <style>
        body {
            background-color: #f4f6f8;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.09);
        }
        h2 {
            text-align: center;
            color: #1d5bac;
            margin-bottom: 30px;
        }
        .message, .error {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .message { background: #d4edda; color: #155724;}
        .error { background: #f8d7da; color: #721c24;}
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #e0e0e0;
            padding: 10px 6px;
            text-align: center;
        }
        th {
            background-color: #1976d2;
            color: #fff;
        }
        tr:nth-child(even) { background-color: #f8fafb; }
        .edit-btn {
            background: #ffc107;
            color: #333;
            padding: 5px 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
        }
        .edit-btn:hover {
            background: #e0a800;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Medication List</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="message"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Type</th>
                <th>Vial Content</th>
                <th>Unit</th>
                <th>Solvent</th>
                <th>Reconstitution Volume</th>
                <th>Conc. After Reconstitution</th>
                <th>Concentration Label</th>
                <th>Diluent</th>
                <th>Expiry Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$medications): ?>
            <tr><td colspan="12">No medications found.</td></tr>
        <?php else: ?>
            <?php foreach($medications as $i => $med): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($med['name']) ?></td>
                    <td><?= isset($types[$med['type']]) ? esc($types[$med['type']]) : '-' ?></td>
                    <td><?= esc($med['vial_content']) ?></td>
                    <td><?= esc($med['unit']) ?></td>
                    <td><?= esc($med['solvent']) ?></td>
                    <td><?= esc($med['Reconsitution_volume']) ?></td>
                    <td><?= esc($med['Conc_after_reconsitution']) ?></td>
                    <td><?= esc($med['Concentration_Label']) ?></td>
                    <td><?= esc($med['Diluent']) ?></td>
                    <td><?= esc($med['Expiry_date']) ?></td>
                    <td>
                        <a href="<?= site_url('medication/edit/' . $med['id']) ?>" class="edit-btn">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>