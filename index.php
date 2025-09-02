<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <div class="row mt-5">
            <div class="col-4">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label for="civil_status" class="form-label">Civil Status</label>
                        <select name="civil_status" id="civil_status" class="form-select">
                            <option value="" disabled selected>Select Civil Status</option>
                            <option value="single">Single</option>
                            <option value="married">Married</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="position" class="form-label">Position</label>
                        <select name="position" id="position" class="form-select" required>
                            <option value="" disabled selected>Select Position</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="employment_status" class="form-label">Employment Status</label>
                        <select name="employment_status" id="employment_status" class="form-select" required>
                            <option value="" disabled selected>Select Employment Status</option>
                            <option value="contractual">Contractual</option>
                            <option value="probationary">Probationary</option>
                            <option value="regular">Regular</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="regular_hours_rendered" class="form-label">Regular Hours Rendered</label>
                        <input type="number" name="regular_hours_rendered" id="regular_hours_rendered" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="ot_hours" class="form-label">Over Time Hours</label>
                        <input type="number" name="ot_hours" id="ot_hours" class="form-control" min="0">
                    </div>
                    <input type="submit" value="Submit" name="submit" class="btn btn-success w-100">
                </form>
            </div>
            <div class="col-8">
                <?php
                    include 'Employee.php';
                    if(isset($_POST["submit"]))
                    {
                        //Input
                        $name = $_POST["name"]; 
                        $civil_status = $_POST["civil_status"];
                        $position = $_POST["position"];
                        $employment_status = $_POST["employment_status"];
                        $regular_hours_rendered = $_POST["regular_hours_rendered"];
                        $ot_hours = $_POST["ot_hours"];

                        $employee = new Employee($name, $civil_status, $position, $employment_status, $regular_hours_rendered, $ot_hours);
                ?>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th class="bg-dark text-white w-25">Full Name</th>
                            <td><?= $employee->getName() ?></td>
                        </tr>
                        <tr>
                            <th class="bg-dark text-white">Civil Status</th>
                            <td><?= $employee->getCivilStatus() ?></td>
                        </tr>
                        <tr>
                            <th class="bg-dark text-white">Position</th>
                            <td><?= $employee->getPosition() ?></td>
                        </tr>
                        <tr>
                            <th class="bg-dark text-white">Employment Status</th>
                            <td><?= $employee->getEmploymentStatus() ?></td>
                        </tr>
                        <tr>
                            <th class="bg-dark text-white">Gross Income</th>
                            <td>
                                <?= number_format($employee->computeGrossIncome(), 2); ?>
                                <br>
                                <small class="text-muted fst-italic">Regular Pay: (<?= $employee->getRegularHours(). "hrs" ?> x <?=$employee->getRegularRate();?>) + OT Pay: (<?= $employee->getOTHours(). "hrs"; ?> x <?= $employee->getOTRate() ?>)</small>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-dark text-white">Net Income</th>
                            <td>
                                <?= number_format($employee->computeNetIncome(), 2);?>
                                <br>
                                <small class="text-muted fst-italic">
                                    Gross Income: (<?= number_format($employee->computeGrossIncome(), 2); ?>) - ( Tax: <?= number_format($employee->computeTax(), 2);0 ?> + Health Care: <?= number_format($employee->getHealthCare(), 2);?>)
                                </small>
                            </td>
                        </tr>
                    </table>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
