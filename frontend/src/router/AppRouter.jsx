import { Navigate, Outlet, RouterProvider, createBrowserRouter } from 'react-router-dom';
import { LoginPage } from '../modules/auth/pages/LoginPage.jsx';
import { DashboardPage } from '../modules/dashboard/pages/DashboardPage.jsx';
import { ProductsPage } from '../modules/products/pages/ProductsPage.jsx';
import { ProductDetailPage } from '../modules/products/pages/ProductDetailPage.jsx';
import { InventoryPage } from '../modules/inventory/pages/InventoryPage.jsx';
import { TransferPage } from '../modules/inventory/pages/TransferPage.jsx';
import { ReservationsPage } from '../modules/reservations/pages/ReservationsPage.jsx';
import { ExpirationPage } from '../modules/expiration/pages/ExpirationPage.jsx';
import { ReportsPage } from '../modules/reports/pages/ReportsPage.jsx';
import { NotificationsPage } from '../modules/notifications/pages/NotificationsPage.jsx';
import { PredictionsPage } from '../modules/predictions/pages/PredictionsPage.jsx';
import { Sidebar } from '../shared/components/Sidebar.jsx';
import { Navbar } from '../shared/components/Navbar.jsx';

function AppShell() {
  return (
    <div className="flex min-h-screen bg-slate-50">
      <Sidebar />
      <main className="min-w-0 flex-1">
        <Navbar />
        <div className="p-6"><Outlet /></div>
      </main>
    </div>
  );
}

const router = createBrowserRouter([
  { path: '/login', element: <LoginPage /> },
  {
    path: '/',
    element: <AppShell />,
    children: [
      { index: true, element: <Navigate to="/dashboard" replace /> },
      { path: 'dashboard', element: <DashboardPage /> },
      { path: 'products', element: <ProductsPage /> },
      { path: 'products/new', element: <ProductsPage mode="create" /> },
      { path: 'products/:id', element: <ProductDetailPage /> },
      { path: 'inventory', element: <InventoryPage /> },
      { path: 'inventory/transfer', element: <TransferPage /> },
      { path: 'inventory/entry', element: <InventoryPage intent="entry" /> },
      { path: 'inventory/exit', element: <InventoryPage intent="exit" /> },
      { path: 'reservations', element: <ReservationsPage /> },
      { path: 'expiration', element: <ExpirationPage /> },
      { path: 'reports', element: <ReportsPage /> },
      { path: 'notifications', element: <NotificationsPage /> },
      { path: 'predictions', element: <PredictionsPage /> },
    ],
  },
]);

export function AppRouter() {
  return <RouterProvider router={router} />;
}
