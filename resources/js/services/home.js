import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getHomeData = async () => {
  try {
    const response = await axios.get(`${getUrl}/home`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
