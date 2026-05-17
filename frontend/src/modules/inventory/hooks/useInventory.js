import { useMutation, useQuery } from '@tanstack/react-query';
import { axiosClient } from '../../../shared/api/axiosClient';
import { endpoints } from '../../../shared/api/endpoints';

export function useInventory(locationId) {
  const stockQuery = useQuery({
    queryKey: ['inventory', locationId],
    queryFn: async () => {
      const { data } = await axiosClient.get(endpoints.inventory, { params: { location_id: locationId } });
      return data.data ?? data;
    },
    retry: false,
  });

  const transferMutation = useMutation({
    mutationFn: async (payload) => {
      const { data } = await axiosClient.post(endpoints.transfer, payload);
      return data;
    },
  });

  return { stockQuery, transferMutation };
}
