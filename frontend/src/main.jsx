import React from 'react';
import ReactDOM from 'react-dom/client';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { AuthProvider } from './shared/context/AuthContext.jsx';
import { LocationProvider } from './shared/context/LocationContext.jsx';
import { AppRouter } from './router/AppRouter.jsx';
import './styles.css';

const queryClient = new QueryClient();

ReactDOM.createRoot(document.getElementById('root')).render(
  <React.StrictMode>
    <QueryClientProvider client={queryClient}>
      <AuthProvider>
        <LocationProvider>
          <AppRouter />
        </LocationProvider>
      </AuthProvider>
    </QueryClientProvider>
  </React.StrictMode>,
);
