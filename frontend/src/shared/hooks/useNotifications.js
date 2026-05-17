import { useQuery } from '@tanstack/react-query';
import { axiosClient } from '../api/axiosClient';
import { endpoints } from '../api/endpoints';

export function useNotifications(locationId) {
  return useQuery({
    queryKey: ['notifications', locationId],
    queryFn: async () => {
      const { data } = await axiosClient.get(endpoints.notifications, { params: { location_id: locationId } });
      return data;
    },
    enabled: Boolean(localStorage.getItem('inventory_token')),
  });
}
