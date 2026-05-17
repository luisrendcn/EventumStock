import { createContext, useContext, useMemo, useState } from 'react';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => {
    const raw = localStorage.getItem('inventory_user');
    return raw ? JSON.parse(raw) : null;
  });

  const value = useMemo(() => ({
    user,
    login(payload) {
      localStorage.setItem('inventory_token', payload.token);
      localStorage.setItem('inventory_user', JSON.stringify(payload.user));
      setUser(payload.user);
    },
    logout() {
      localStorage.removeItem('inventory_token');
      localStorage.removeItem('inventory_user');
      setUser(null);
    },
  }), [user]);

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuthContext() {
  return useContext(AuthContext);
}
