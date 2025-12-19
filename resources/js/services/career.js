import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getCareers = async () => {
  try {
    const response = await axios.get(`${getUrl}/careers`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getCareerDetail = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/careers/${slug}`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

