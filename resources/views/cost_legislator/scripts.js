// resources/views/cost_legislator/scripts.js
document.addEventListener('DOMContentLoaded', function () {
    function valNumber(selector) {
        var el = document.querySelector(selector);
        if (!el) return 0;
        var v = parseFloat(el.value);
        return isNaN(v) ? 0 : v;
    }
    function setVal(selector, value) {
        var el = document.querySelector(selector);
        if (!el) return;
        el.value = value;
    }
    function calculateTotals() {
        var villaCount = valNumber('input[name="villa_count"]');
        var townhouseCount = valNumber('input[name="townhouse_count"]');
        var apartmentCount = valNumber('input[name="apartment_count"]');
        var totalUnits = villaCount + townhouseCount + apartmentCount;
        setVal('input[name="total_units"]', totalUnits);

        var villaAvgPrice = valNumber('input[name="villa_avg_price"]');
        var townhouseAvgPrice = valNumber('input[name="townhouse_avg_price"]');
        var apartmentAvgPrice = valNumber('input[name="apartment_avg_price"]');

        var villaTotal = villaCount * villaAvgPrice;
        var townhouseTotal = townhouseCount * townhouseAvgPrice;
        var apartmentTotal = apartmentCount * apartmentAvgPrice;

        setVal('input[name="villa_total"]', villaTotal);
        setVal('input[name="townhouse_total"]', townhouseTotal);
        setVal('input[name="apartment_total"]', apartmentTotal);

        var totalProjectValue = villaTotal + townhouseTotal + apartmentTotal;
        setVal('input[name="total_project_value"]', totalProjectValue);

        var fixedMarketing = valNumber('input[name="fixed_marketing_cost"]');
        var periodicMarketing = valNumber('input[name="periodic_marketing_cost"]');
        var staffConsultant = valNumber('input[name="staff_consultant_cost"]');
        var generalExpenses = valNumber('input[name="general_expenses_cost"]');
        var totalBeforeCommissions = fixedMarketing + periodicMarketing + staffConsultant + generalExpenses;
        setVal('input[name="total_cost_before_commissions"]', totalBeforeCommissions);

        var salesCommissions = valNumber('input[name="sales_commissions"]');
        var totalCost = totalBeforeCommissions + salesCommissions;
        setVal('input[name="total_cost"]', totalCost);

        var identityCost = valNumber('input[name="identity_cost"]');
        var websiteCost = valNumber('input[name="website_cost"]');
        var openingCost = valNumber('input[name="opening_cost"]');
        var printingCost = valNumber('input[name="printing_cost"]');
        var systemCost = valNumber('input[name="system_cost"]');
        var movieCost = valNumber('input[name="movie_cost"]');
        var designCost = valNumber('input[name="design_cost"]');
        var otherCost = valNumber('input[name="other_cost"]');
        var devicesCost = valNumber('input[name="devices_cost"]');
        var modelsCost = valNumber('input[name="models_cost"]');
        var totalFixedMarketing = identityCost + websiteCost + openingCost + printingCost + systemCost + movieCost + designCost + otherCost + devicesCost + modelsCost;
        setVal('input[name="total_fixed_marketing_cost"]', totalFixedMarketing);

        var adsMonthly = valNumber('input[name="ads_monthly_cost"]');
        var subscriptionsMonthly = valNumber('input[name="subscriptions_monthly_cost"]');
        var productionMonthly = valNumber('input[name="production_monthly_cost"]');
        var cashbackMonthly = valNumber('input[name="cashback_monthly_cost"]');
        var eventsMonthly = valNumber('input[name="events_monthly_cost"]');
        var influencersMonthly = valNumber('input[name="influencers_monthly_cost"]');
        var totalPeriodicMonthly = adsMonthly + subscriptionsMonthly + productionMonthly + cashbackMonthly + eventsMonthly + influencersMonthly;
        setVal('input[name="total_periodic_monthly_cost"]', totalPeriodicMonthly);

        var adsTotal = valNumber('input[name="ads_total_cost"]');
        var subscriptionsTotal = valNumber('input[name="subscriptions_total_cost"]');
        var productionTotal = valNumber('input[name="production_total_cost"]');
        var cashbackTotal = valNumber('input[name="cashback_total_cost"]');
        var eventsTotal = valNumber('input[name="events_total_cost"]');
        var influencersTotal = valNumber('input[name="influencers_total_cost"]');
        var totalPeriodicCost = adsTotal + subscriptionsTotal + productionTotal + cashbackTotal + eventsTotal + influencersTotal;
        setVal('input[name="total_periodic_cost"]', totalPeriodicCost);

        var supervisorSalary = valNumber('input[name="supervisor_salary"]');
        var supervisorCount = valNumber('input[name="supervisor_count"]');
        setVal('input[name="supervisor_monthly_cost"]', supervisorSalary * supervisorCount);

        var salesRepSalary = valNumber('input[name="sales_rep_salary"]');
        var salesRepCount = valNumber('input[name="sales_rep_count"]');
        setVal('input[name="sales_rep_monthly_cost"]', salesRepSalary * salesRepCount);

        var contractsSalary = valNumber('input[name="contracts_salary"]');
        var contractsCount = valNumber('input[name="contracts_count"]');
        setVal('input[name="contracts_monthly_cost"]', contractsSalary * contractsCount);

        var phoneSupervisorSalary = valNumber('input[name="phone_supervisor_salary"]');
        var phoneSupervisorCount = valNumber('input[name="phone_supervisor_count"]');
        setVal('input[name="phone_supervisor_monthly_cost"]', phoneSupervisorSalary * phoneSupervisorCount);

        var callCenterSalary = valNumber('input[name="call_center_salary"]');
        var callCenterCount = valNumber('input[name="call_center_count"]');
        setVal('input[name="call_center_monthly_cost"]', callCenterSalary * callCenterCount);

        var totalStaffCount = supervisorCount + salesRepCount + contractsCount + phoneSupervisorCount + callCenterCount;
        setVal('input[name="total_staff_count"]', totalStaffCount);

        var totalStaffMonthly = (supervisorSalary * supervisorCount) + (salesRepSalary * salesRepCount) + (contractsSalary * contractsCount) + (phoneSupervisorSalary * phoneSupervisorCount) + (callCenterSalary * callCenterCount);
        setVal('input[name="total_staff_monthly_cost"]', totalStaffMonthly);

        var totalSaleMonths = valNumber('input[name="total_sale_months"]') || 1;
        setVal('input[name="total_staff_cost"]', totalStaffMonthly * totalSaleMonths);

        var kayanMonthly = valNumber('input[name="kayan_monthly_cost"]');
        var masarMonthly = valNumber('input[name="masar_monthly_cost"]');
        setVal('input[name="total_consultant_monthly_cost"]', kayanMonthly + masarMonthly);

        var kayanTotal = valNumber('input[name="kayan_total_cost"]');
        var masarTotal = valNumber('input[name="masar_total_cost"]');
        setVal('input[name="total_consultant_cost"]', kayanTotal + masarTotal);

        var totalStaffConsultantMonthly = totalStaffMonthly + (kayanMonthly + masarMonthly);
        setVal('input[name="total_staff_consultant_monthly_cost"]', totalStaffConsultantMonthly);

        var totalStaffConsultantCost = (totalStaffMonthly * totalSaleMonths) + (kayanTotal + masarTotal);
        setVal('input[name="total_staff_consultant_cost"]', totalStaffConsultantCost);

        var operationalMonthly = valNumber('input[name="operational_monthly_cost"]');
        setVal('input[name="total_general_monthly_cost"]', operationalMonthly);

        var operationalTotal = valNumber('input[name="operational_total_cost"]');
        setVal('input[name="total_general_cost"]', operationalTotal);

        var consultantCommissionPerUnit = valNumber('input[name="consultant_commission_per_unit"]');
        var callCenterCommissionPerUnit = valNumber('input[name="call_center_commission_per_unit"]');
        var supervisorCommissionPerUnit = valNumber('input[name="supervisor_commission_per_unit"]');
        var marketingCommissionPerUnit = valNumber('input[name="marketing_commission_per_unit"]');
        var kayanCommissionPerUnit = valNumber('input[name="kayan_commission_per_unit"]');
        var masarCommissionPerUnit = valNumber('input[name="masar_commission_per_unit"]');

        var totalCommissionPerUnit = consultantCommissionPerUnit + callCenterCommissionPerUnit + supervisorCommissionPerUnit + marketingCommissionPerUnit + kayanCommissionPerUnit + masarCommissionPerUnit;
        setVal('input[name="total_commission_per_unit"]', totalCommissionPerUnit);

        var totalCommissionCost = totalCommissionPerUnit * totalUnits;
        setVal('input[name="total_commission_cost"]', totalCommissionCost);

        if (totalProjectValue > 0) {
            setVal('input[name="fixed_marketing_percentage"]', ((fixedMarketing / totalProjectValue) * 100).toFixed(2));
            setVal('input[name="periodic_marketing_percentage"]', ((periodicMarketing / totalProjectValue) * 100).toFixed(2));
            setVal('input[name="staff_consultant_percentage"]', ((staffConsultant / totalProjectValue) * 100).toFixed(2));
            setVal('input[name="general_expenses_percentage"]', ((generalExpenses / totalProjectValue) * 100).toFixed(2));
            setVal('input[name="total_before_commissions_percentage"]', ((totalBeforeCommissions / totalProjectValue) * 100).toFixed(2));
            setVal('input[name="commissions_percentage"]', ((salesCommissions / totalProjectValue) * 100).toFixed(2));
            setVal('input[name="total_cost_percentage"]', ((totalCost / totalProjectValue) * 100).toFixed(2));
        }

        if (totalSaleMonths > 0) {
            setVal('input[name="avg_monthly_marketing_cost"]', (periodicMarketing / totalSaleMonths).toFixed(0));
            setVal('input[name="avg_monthly_staff_cost"]', (staffConsultant / totalSaleMonths).toFixed(0));
            setVal('input[name="avg_monthly_general_cost"]', (generalExpenses / totalSaleMonths).toFixed(0));
        }
    }

    var inputs = document.querySelectorAll('input[type="number"], select');
    inputs.forEach(function(input){
        input.addEventListener('input', calculateTotals);
        input.addEventListener('change', calculateTotals);
    });
    calculateTotals();
});
