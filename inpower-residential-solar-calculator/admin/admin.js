document.addEventListener('DOMContentLoaded', function () {
    let kitCounter = document.querySelectorAll('.kit').length;
    const container = document.getElementById('repeater-container');
    const addKitButton = document.getElementById('add-kit');

    addKitButton.addEventListener('click', function () {
        addKit();
    });

    container.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('add-spend')) {
            addSpend(e.target);
        } else if (e.target && e.target.classList.contains('add-repayment')) {
            addRepayment(e.target);
        } else if (e.target && e.target.classList.contains('add-component')) {
            addComponent(e.target);
        } else if (e.target && e.target.classList.contains('remove-field')) {
            removeField(e.target);
        } else if (e.target && e.target.classList.contains('remove-kit')) {
            removeKit(e.target);
        }
    });

    function addKit() {
        const kitIndex = kitCounter++;
        const kitHTML = `
            <div class="kit" data-index="${kitIndex}">
                <h3>Kit</h3>
                <input type="text" name="calculator_config_options[${kitIndex}][kit_name]" placeholder="Kit Name">
                
                <h4>Monthly Electricity Spend</h4>
                <div class="monthly-electricity-spend">
                    <button type="button" class="add-spend button button-primary">+</button>
                </div>
                
                <h4>Monthly Repayment</h4>
                <div class="monthly-repayment">
                    <button type="button" class="add-repayment button button-primary">+</button>
                </div>
                
                <h4>Component</h4>
                <div class="component">
                    <button type="button" class="add-component button button-primary">+</button>
                </div>
                <div class="lastfields">
                <div class="additional">
                <h4>Additional Text</h4>
                <input type="text" name="calculator_config_options[${kitIndex}][additional]" placeholder="Additional Text">
                </div>
                <div class="totalcost">
                <h4>Total Cost</h4>
                <input type="number" name="calculator_config_options[${kitIndex}][total_cost]" placeholder="Total Cost" step="0.01">
                </div>
                <div class="system">
                <h4>System Type</h4>
                <select name="calculator_config_options[${kitIndex}][system_type]">
                    <option value="">--</option>
                    <option value="Entry-Level Kits">Entry-Level Kits</option>
                    <option value="Enhanced Performance Kits">Enhanced Performance Kits</option>
                    <option value="Premium Performance Kits">Premium Performance Kits</option>
                </select>

                </div>
                </div>
                <button type="button" class="remove-kit button button-secondary">Remove Kit</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', kitHTML);
    }

    function addSpend(button) {
        const kit = button.closest('.kit');
        const kitIndex = kit.dataset.index;
        const spendIndex = kit.querySelectorAll('.monthly-electricity-spend .spend').length;
        const spendHTML = `
            <div class="spend">
                <input type="number" name="calculator_config_options[${kitIndex}][monthly_electricity_spend][${spendIndex}][amount]" step="0.01" placeholder="Amount">
                <input type="number" name="calculator_config_options[${kitIndex}][monthly_electricity_spend][${spendIndex}][period]" step="0.01" placeholder="Period">
                <input type="number" name="calculator_config_options[${kitIndex}][monthly_electricity_spend][${spendIndex}][savings]" step="0.01" placeholder="Savings">
                <button type="button" class="remove-field button button-secondary">-</button>
            </div>
        `;
        button.insertAdjacentHTML('beforebegin', spendHTML);
    }

    function addRepayment(button) {
        const kit = button.closest('.kit');
        const kitIndex = kit.dataset.index;
        const repaymentIndex = kit.querySelectorAll('.monthly-repayment .repayment').length;
        const repaymentHTML = `
            <div class="repayment">
                <input type="number" name="calculator_config_options[${kitIndex}][monthly_repayment][${repaymentIndex}][term]" placeholder="Term">
                <input type="number" name="calculator_config_options[${kitIndex}][monthly_repayment][${repaymentIndex}][amount]" step="0.01" placeholder="Amount">
                <button type="button" class="remove-field button button-secondary">-</button>
            </div>
        `;
        button.insertAdjacentHTML('beforebegin', repaymentHTML);
    }

    function addComponent(button) {
        const kit = button.closest('.kit');
        const kitIndex = kit.dataset.index;
        const componentIndex = kit.querySelectorAll('.component .component-field').length;
        const componentHTML = `
            <div class="component-field">
                <input type="text" name="calculator_config_options[${kitIndex}][component][${componentIndex}][name]" placeholder="Name">
                <input type="number" name="calculator_config_options[${kitIndex}][component][${componentIndex}][quantity]" placeholder="Quantity">
                <button type="button" class="remove-field button button-secondary">-</button>
            </div>
        `;
        button.insertAdjacentHTML('beforebegin', componentHTML);
    }

    function removeField(button) {
        button.parentElement.remove();
    }

    function removeKit(button) {
        button.closest('.kit').remove();
    }
});
