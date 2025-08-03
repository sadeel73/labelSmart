<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medication</title>
    <style>
        body {
            height: 100%;
            width: 100%;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        .form-container {
            background-color: white;
            padding: 25px;
            max-width: 700px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: rgba(29, 91, 172, 1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: rgba(29, 91, 172, 1);
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .submit-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #1976d2;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #125ea2;
        }

        .message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add Medication</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="message">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <form action="<?= route_to('medication.store') ?>" method="POST">

        <div class="form-group">
            <label for="name">Medication Name</label>
            <input type="text" name="name" value="<?= old('name') ?>" required>
            <div class="error"><?= session('validation')?->getError('name') ?></div>
        </div>

        <div class="form-group">
            <label for="type">Type</label>
            <select name="type" required>
                <option value=""></option>
                <?php foreach($medication_type_list as $data): ?>
                    <option value="<?= $data['id'] ?>" <?= old('type') == $data['id'] ? 'selected' : '' ?>>
                        <?= $data['type_Eng'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="error"><?= session('validation')?->getError('type') ?></div>
        </div>

        <div class="form-group">
            <label for="vial_content">Vial Content</label>
            <input type="text" name="vial_content" value="<?= old('vial_content') ?>" required>
            <div class="error"><?= session('validation')?->getError('vial_content') ?></div>
        </div>

        <div class="form-group">
            <label for="unit">Unit</label>
            <input type="text" name="unit" value="<?= old('unit') ?>" required>
            <div class="error"><?= session('validation')?->getError('unit') ?></div>
        </div>

        <div class="form-group">
            <label for="solvent">Solvent</label>
            <input type="text" name="solvent" value="<?= old('solvent') ?>">
            <div class="error"><?= session('validation')?->getError('solvent') ?></div>
        </div>

        <div class="form-group">
            <label for="Reconsitution_volume">Reconstitution Volume</label>
            <input type="text" name="Reconsitution_volume" value="<?= old('Reconsitution_volume') ?>">
            <div class="error"><?= session('validation')?->getError('Reconsitution_volume') ?></div>
        </div>

        <div class="form-group"><label for="Conc_after_reconsitution">Conc. After Reconstitution</label>
            <input type="text" name="Conc_after_reconsitution" value="<?= old('Conc_after_reconsitution') ?>">
            <div class="error"><?= session('validation')?->getError('Conc_after_reconsitution') ?></div>
        </div>

        <div class="form-group">
            <label for="Concentration_Label">Concentration Label</label>
            <input type="text" name="Concentration_Label" value="<?= old('Concentration_Label') ?>">
            <div class="error"><?= session('validation')?->getError('Concentration_Label') ?></div>
        </div>

        <div class="form-group">
            <label for="Diluent">Diluent</label>
            <input type="text" name="Diluent" value="<?= old('Diluent') ?>">
            <div class="error"><?= session('validation')?->getError('Diluent') ?></div>
        </div>

        <div class="form-group">
            <label for="Expiry_date">Expiry Date</label>
            <input type="date" name="Expiry_date" value="<?= old('Expiry_date') ?>" required>
            <div class="error"><?= session('validation')?->getError('Expiry_date') ?></div>
        </div>

        <button type="submit" class="submit-btn">Save Medication</button>
    </form>
</div>

</body>
</html>