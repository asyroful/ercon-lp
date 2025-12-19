import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getCompanyData = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/company/${slug}`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
