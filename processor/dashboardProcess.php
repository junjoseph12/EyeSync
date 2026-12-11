<?php
class DashboardProcess {
    private $controller;

    public function __construct($controller) {
        $this->controller = $controller;
    }

    public function processDashboard($salesFilter, $appointmentFilter) {
        $income = $this->controller->getTotalIncome($salesFilter);
        $expense = $this->controller->getTotalExpense();
        $labelsAndSales = $this->controller->getSalesData($salesFilter);
        $mostSoldItems = $this->controller->getMostSoldItems();
        $lowItems = $this->controller->getLowStockItems();
    
        return [
            'income' => $income,
            'expense' => $expense,
            'profit' => $income - $expense,
            'labels' => $labelsAndSales['labels'],
            'sales' => $labelsAndSales['sales'],
            'mostSoldItems' => $mostSoldItems,
            'awaitingOrders' => $this->controller->getAwaitingOrders(),
            'pendingApprovedAppointments' => $this->controller->getUpcomingAppointments(),
            'lowItems'=> $lowItems,
            'totalAppointments' => $this->controller->getTotalAppointments($appointmentFilter),
            'completedAppointments' => $this->controller->getCompletedAppointments($appointmentFilter),
            'canceledAppointments' => $this->controller->getCanceledAppointments($appointmentFilter),
            'salesFilter' => $salesFilter,
            'appointmentFilter' => $appointmentFilter
        ];
    }
}
?>
