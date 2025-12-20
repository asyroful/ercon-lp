import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getServices = async () => {
  try {
    const response = await axios.get(`${getUrl}/services`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getAllServices = async (withSubservice = false) => {
  try {
    const response = await axios.get(`${getUrl}/services/all`, {
      params: { with_subservice: withSubservice }
    });
  
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
