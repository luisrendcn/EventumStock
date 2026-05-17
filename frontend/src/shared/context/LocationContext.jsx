import { createContext, useContext, useMemo, useState } from 'react';

const LocationContext = createContext(null);

export function LocationProvider({ children }) {
  const [locationId, setLocationId] = useState(localStorage.getItem('active_location') ?? '');

  const value = useMemo(() => ({
    locationId,
    setLocationId(next) {
      localStorage.setItem('active_location', next);
      setLocationId(next);
    },
  }), [locationId]);

  return <LocationContext.Provider value={value}>{children}</LocationContext.Provider>;
}

export function useLocationContext() {
  return useContext(LocationContext);
}
