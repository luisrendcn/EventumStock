import { useQuery } from '@tanstack/react-query';
import { axiosClient } from '../../../shared/api/axiosClient';
import { endpoints } from '../../../shared/api/endpoints';

export function useProducts(filters) {
  return useQuery({
    queryKey: ['products', filters],
    queryFn: async () => {
      const { data } = await axiosClient.get(endpoints.products, { params: filters });
      return data.data ?? data;
    },
    retry: false,
  });
}
