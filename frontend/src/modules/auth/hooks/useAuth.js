import { useMutation } from '@tanstack/react-query';
import { axiosClient } from '../../../shared/api/axiosClient';
import { endpoints } from '../../../shared/api/endpoints';
import { useAuthContext } from '../../../shared/context/AuthContext.jsx';

export function useAuth() {
  const auth = useAuthContext();

  const loginMutation = useMutation({
    mutationFn: async (payload) => {
      const { data } = await axiosClient.post(endpoints.login, payload);
      return data;
    },
    onSuccess: auth.login,
  });

  return { ...auth, loginMutation };
}
